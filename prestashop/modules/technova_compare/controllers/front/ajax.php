<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

// Load model classes (not auto-loaded when controller is called directly)
require_once dirname(__FILE__) . '/../../models/CompareProduct.php';
require_once dirname(__FILE__) . '/../../models/CompareCookieManager.php';
require_once dirname(__FILE__) . '/../../models/CompareSessionManager.php';
require_once dirname(__FILE__) . '/../../models/CompareFeatureBuilder.php';
require_once dirname(__FILE__) . '/../../models/CompareValidator.php';
require_once dirname(__FILE__) . '/../../models/CompareLogger.php';
require_once dirname(__FILE__) . '/../../src/Repository/CompareRepository.php';

/**
 * AJAX controller for Technova Compare.
 * URL: /module/technova_compare/ajax
 */
class technova_compareAjaxModuleFrontController extends ModuleFrontController
{
    public $ajax = true;
    public $ssl  = true;

    private CompareLogger $logger;

    public function initContent(): void
    {
        // Never call parent::initContent() — it renders a full HTML page
        // which would corrupt the JSON response.
        if (ob_get_level()) {
            ob_end_clean();
        }

        header('Content-Type: application/json; charset=utf-8');

        $this->logger = new CompareLogger();

        $action    = (string) Tools::getValue('action', '');
        $token     = (string) Tools::getValue('token', '');
        $idProduct = (int)    Tools::getValue('id_product', 0);

        $this->logger->info('request', [
            'action'     => $action,
            'id_product' => $idProduct,
            'ip'         => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        ]);

        if (!$this->isValidToken($token)) {
            $this->logger->warn('token_invalid', [
                'action'     => $action,
                'id_product' => $idProduct,
            ]);
            $this->sendJson([
                'success' => false,
                'message' => 'Invalid security token',
            ]);
        }

        try {
            $cookieManager  = new CompareCookieManager();
            $sessionManager = new CompareSessionManager();
            $repository     = new CompareRepository();
            $validator      = new CompareValidator();

            // Boot session from cookie on first request — ensures the list
            // is available even after a new PHP session (browser restart etc.)
            $sessionManager->bootFromCookie($cookieManager);

            switch ($action) {
                case 'add':
                    $result = $this->handleAdd($idProduct, $sessionManager, $cookieManager, $repository, $validator);
                    break;
                case 'remove':
                    $result = $this->handleRemove($idProduct, $sessionManager, $cookieManager, $repository);
                    break;
                case 'clear':
                    $result = $this->handleClear($sessionManager, $cookieManager, $repository);
                    break;
                case 'get_list':
                    $result = $this->handleGetList($sessionManager, $cookieManager, $repository);
                    break;
                case 'get_products':
                    $result = $this->handleGetProducts($sessionManager, $cookieManager, $repository);
                    break;
                default:
                    $this->logger->warn('unknown_action', ['action' => $action]);
                    $result = ['success' => false, 'message' => 'Invalid action'];
            }

            if (isset($result['success']) && $result['success']) {
                $this->logger->info('response_ok', [
                    'action'   => $action,
                    'products' => $result['products'] ?? [],
                ]);
            } else {
                $this->logger->warn('response_fail', [
                    'action'  => $action,
                    'message' => $result['message'] ?? 'unknown',
                ]);
            }

            $this->sendJson($result);

        } catch (Throwable $e) {
            $this->logger->error('exception', [
                'action'  => $action,
                'message' => $e->getMessage(),
                'file'    => basename($e->getFile()),
                'line'    => $e->getLine(),
            ]);
            $this->sendJson([
                'success' => false,
                'message' => 'An error occurred',
                'debug'   => $e->getMessage(),
            ]);
        }
    }

    /**
     * Encode, send JSON and terminate immediately.
     * die() is critical — without it PrestaShop appends HTML to the response.
     */
    private function sendJson(array $payload): void
    {
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        if ($json === false) {
            die('{"success":false,"message":"JSON encoding failed"}');
        }
        die($json);
    }

    /**
     * Dual token validation for PS 8.2 AJAX.
     * PS can regenerate the session between page load and AJAX call,
     * invalidating Tools::getToken(). We also accept a stable token
     * derived from the permanent shop secret (_COOKIE_KEY_).
     */
    private function isValidToken(string $token): bool
    {
        if (empty($token)) {
            return false;
        }

        if (hash_equals((string) Tools::getToken(false), $token)) {
            return true;
        }

        $stableToken = md5(_COOKIE_KEY_ . 'technova_compare' . (string) $this->context->shop->id);
        return hash_equals($stableToken, $token);
    }

    private function handleAdd(
        int $idProduct,
        CompareSessionManager $sessionManager,
        CompareCookieManager  $cookieManager,
        CompareRepository     $repository,
        CompareValidator      $validator
    ): array {
        $current    = $sessionManager->getProducts();
        $validation = $validator->canAddProduct($idProduct, $current);

        if (!$validation['valid']) {
            $this->logger->warn('add_rejected', [
                'id_product' => $idProduct,
                'reason'     => implode(', ', $validation['errors']),
            ]);
            return ['success' => false, 'message' => implode(', ', $validation['errors'])];
        }

        $sessionManager->addProduct($idProduct);

        // Sync cookie immediately so it persists if the session is lost
        $cookieManager->syncFromSession($sessionManager);

        if ($this->context->customer->isLogged()) {
            $repository->addProduct($idProduct, (int) $this->context->customer->id, null);
        }

        $products = $sessionManager->getProducts();
        $this->logger->info('add_success', [
            'id_product' => $idProduct,
            'list'       => $products,
        ]);

        return [
            'success'      => true,
            'message'      => 'Product added to comparison',
            'products'     => $products,
            'max_products' => (int) (Configuration::get('TECHNOVA_COMPARE_MAX_PRODUCTS') ?: 4),
        ];
    }

    private function handleRemove(
        int $idProduct,
        CompareSessionManager $sessionManager,
        CompareCookieManager  $cookieManager,
        CompareRepository     $repository
    ): array {
        $sessionManager->removeProduct($idProduct);
        $cookieManager->syncFromSession($sessionManager);

        if ($this->context->customer->isLogged()) {
            $repository->removeProduct($idProduct, (int) $this->context->customer->id, null);
        }

        $products = $sessionManager->getProducts();
        $this->logger->info('remove_success', [
            'id_product' => $idProduct,
            'list'       => $products,
        ]);

        return [
            'success'  => true,
            'message'  => 'Product removed from comparison',
            'products' => $products,
        ];
    }

    private function handleClear(
        CompareSessionManager $sessionManager,
        CompareCookieManager  $cookieManager,
        CompareRepository     $repository
    ): array {
        $sessionManager->clear();
        $cookieManager->syncFromSession($sessionManager);

        if ($this->context->customer->isLogged()) {
            $repository->clearCustomerProducts((int) $this->context->customer->id);
        }

        $this->logger->info('clear_success', []);

        return [
            'success'  => true,
            'message'  => 'Comparison list cleared',
            'products' => [],
        ];
    }

    private function handleGetList(
        CompareSessionManager $sessionManager,
        CompareCookieManager  $cookieManager,
        CompareRepository     $repository
    ): array {
        $products = $sessionManager->getProducts();

        // Merge DB products for logged-in customers
        if ($this->context->customer->isLogged()) {
            $dbProducts = $repository->getCustomerProducts((int) $this->context->customer->id);
            $products   = array_values(array_unique(array_merge($products, $dbProducts)));
            // Keep session in sync with DB
            foreach ($dbProducts as $id) {
                $sessionManager->addProduct($id);
            }
            $cookieManager->syncFromSession($sessionManager);
            $products = $sessionManager->getProducts();
        }

        return [
            'success'      => true,
            'products'     => $products,
            'max_products' => (int) (Configuration::get('TECHNOVA_COMPARE_MAX_PRODUCTS') ?: 4),
        ];
    }

    private function handleGetProducts(
        CompareSessionManager $sessionManager,
        CompareCookieManager  $cookieManager,
        CompareRepository     $repository
    ): array {
        $ids    = $sessionManager->getProducts();
        $max    = (int) (Configuration::get('TECHNOVA_COMPARE_MAX_PRODUCTS') ?: 4);
        $ids    = array_slice($ids, 0, max(0, $max));
        $idLang = (int) $this->context->language->id;
        $products   = [];
        $loadedIds  = [];

        foreach ($ids as $idProduct) {
            try {
                $products[]  = (new CompareProduct((int) $idProduct, $idLang))->toArray();
                $loadedIds[] = (int) $idProduct;
            } catch (Throwable $e) {
                $this->logger->warn('product_load_failed', [
                    'id_product' => $idProduct,
                    'message'    => $e->getMessage(),
                ]);
            }
        }

        // Attach features to each product for modal rendering
        if (!empty($loadedIds)) {
            $featureBuilder = new CompareFeatureBuilder();
            $allFeatures    = $featureBuilder->getProductsFeatures($loadedIds);

            foreach ($products as &$product) {
                $pid      = (int) $product['id_product'];
                $features = $allFeatures[$pid] ?? [];
                // Flatten to name => value string for easy JS consumption
                $flat = [];
                foreach ($features as $fData) {
                    $flat[$fData['name']] = implode(', ', $fData['values'] ?? []);
                }
                $product['features'] = $flat;
            }
            unset($product);
        }

        return ['success' => true, 'products' => $products, 'count' => count($products)];
    }
}
