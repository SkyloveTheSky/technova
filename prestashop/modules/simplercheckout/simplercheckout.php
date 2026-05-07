<?php

/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License version 3.0
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 */

use PrestaShop\PrestaShop\Adapter\Entity\HelperForm;
use PrestaShop\PrestaShop\Adapter\Entity\PaymentModule;
use PrestaShop\PrestaShop\Core\Payment\PaymentOption;
use Simpler\Checkout\Admin\SettingsForm;
use Simpler\Checkout\Compatibility\BankTransferModules;
use Simpler\Checkout\Compatibility\CodModules;
use Simpler\Checkout\Compatibility\DiscountModules;
use Simpler\Checkout\Compatibility\GiftWrapModules;
use Simpler\Checkout\Compatibility\AsyncPaymentModules;
use Simpler\Checkout\Database\OrderTable;
use Simpler\Checkout\Helper\ContextHelper;
use Simpler\Checkout\Helper\OrderHelper;
use Simpler\Checkout\Presenter\ButtonPresenter;
use Simpler\Checkout\Presenter\CartPresenter;
use Simpler\Checkout\Presenter\ProductPresenter;
use Simpler\Checkout\Simpler;

/*
 * Check for the presence of an always-existing PrestaShop constant, and if it
 * does not exist, stop the module from loading. The sole purpose of this
 * is to prevent malicious visitors to load this file directly.
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

/*
 * Composer provides a convenient, automatically generated class loader for
 * this application. We'll simply require it into the script here, so
 * we don't need to manually load our classes.
 */
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

class SimplerCheckout extends PaymentModule
{
    use BankTransferModules;
    use CodModules;
    use DiscountModules;
    use GiftWrapModules;
    use AsyncPaymentModules;

    private const DEFAULT_HOOKS = [
        'displayCartModalFooter',
        'displayCheckoutSummaryTop',
        'displayExpressCheckout',
        'displayHeader',
        'displayProductActions',
        'displaySimplerProductCheckout',
        'displaySimplerCartCheckout',
        'actionSimplerCheckoutBuildQuote',
        'actionSimplerCheckoutOrderPayment',
        'actionSimplerCheckoutOrderAddons',
        'actionSimplerCheckoutSubmitOrder',
        'displayOverrideTemplate',
        'actionSimplerCheckoutAddExtraDataToPayload',
        'actionSimplerCheckoutBeforePaymentOptions',
        'actionSimplerCheckoutAfterAddCustomerToQuote',
        'actionSimplerCheckoutOrderStatus',
        'actionSimplerCheckoutOrderStatusOnAsyncPaymentUpdate',
        'actionSimplerCheckoutEditableStatusesOnAsyncPaymentUpdate',
    ];

    private const SAVED_PLUGIN_VERSION = 'SIMPLER_SAVED_PLUGIN_VERSION';

    /**
     * @var Db
     */
    private $db;

    public function __construct()
    {
        $this->configure();
        parent::__construct();
        $this->displayMissingCredentialsWarning();
        $this->db = \Db::getInstance();

        if (!\Configuration::get(self::SAVED_PLUGIN_VERSION) || version_compare($this->version, \Configuration::get(self::SAVED_PLUGIN_VERSION), '!=')) {
            $this->manualInstall();
        }
    }

    private function configure()
    {
        // Serves as an internal identifier. The value MUST be the same as the
        // module’s folder and main class file. Accepts lower case letters and numbers.
        $this->name = 'simplercheckout';
        $this->module_key = '6981d384aaa03ee944adaf193ae15626';
        $this->tab = 'payments_gateways';
        $this->version = '1.6.10';
        $this->author = 'Simpler';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = [
            'min' => '1.7.5.0',
            'max' => '9.1.0',
        ];
        $this->bootstrap = true;
        $this->displayName = 'Simpler checkout';
        $this->description = 'The Simpler Checkout button lets your customers complete their purchases in seconds, in any device or browser and without a password.';
        $this->confirmUninstall = $this->l(
            'Are you sure you want to uninstall?'
        );
    }

    public function install()
    {
        \PrestaShopLogger::addLog('Install Simpler v=' . $this->version);
        if (!parent::install()) {
            return false;
        }
        if (!$this->registerHook(self::DEFAULT_HOOKS)) {
            return false;
        }
        if (!$this->createTable()) {
            return false;
        }
        if (!$this->installPendingStatus()) {
            return false;
        }
        $this->uninstallOldOverride();
        \Configuration::updateValue(self::SAVED_PLUGIN_VERSION, $this->version);
        \PrestaShopLogger::addLog('Simpler v=' . $this->version . ' installed');

        return true;
    }

    public function manualInstall()
    {
        \PrestaShopLogger::addLog('Manual install Simpler v=' . $this->version);
        $this->uninstallOldOverride();
        $this->registerHook(self::DEFAULT_HOOKS);
        $this->installPendingStatus();
        \Configuration::updateValue(self::SAVED_PLUGIN_VERSION, $this->version);
        \PrestaShopLogger::addLog('Simpler v=' . $this->version . ' installed');

        return true;
    }

    protected function installPendingStatus()
    {
        if ($status_id = OrderHelper::getSimplerPendingStatusId()) {
            \Configuration::updateValue(Simpler::DEFAULT_PENDING_STATUS, $status_id);
            return true;
        }

        if ($status_id = OrderHelper::installSimplerPendingStatus()) {
            \Configuration::updateValue(Simpler::DEFAULT_PENDING_STATUS, $status_id);
            return true;
        }

        return false;
    }

    public function uninstall()
    {
        $this->db->execute(OrderTable::drop());
        $this->uninstallOldOverride();

        return parent::uninstall();
    }

    public function enable($force_all = false)
    {
        if (!parent::enable($force_all)) {
            return false;
        }

        return true;
    }

    public function disable($force_all = false)
    {
        if (!parent::disable($force_all)) {
            return false;
        }

        return true;
    }

    public function getContent()
    {
        $helper = new HelperForm();
        $form = new SettingsForm($this, $helper);

        $output = '';

        // this part is executed only when the form is submitted
        if (\Tools::isSubmit('submit' . $this->name)) {
            $output .= $form->handleSubmit();
        }
        $output .= $this->display(__FILE__, 'intro.tpl');
        $output .= $this->display(__FILE__, 'info.tpl');
        $output .= $form->displayForm();

        return $output;
    }

    public function hookPaymentOption($params)
    {
        $option = new PaymentOption();

        return [];
    }

    public function hookDisplayHeader($params)
    {
        if (method_exists($this->context->controller, 'registerJavascript')) {
            $this->context->controller->registerJavascript(
                'simpler-checkout-sdk',
                Simpler::getSdkUrl(),
                [
                    'position' => 'head',
                    'priority' => 200,
                    'server' => 'remote',
                    'attributes' => 'async',
                ]
            );
        } else {
            $this->context->controller->addJS(Simpler::getSdkUrl(), false);
        }

        $appId = \Configuration::get(Simpler::APP_ID_KEY);
        if (!$appId) {
            return;
        }

        $this->context->smarty->assign([
            'appId' => $appId,
        ]);

        return $this->fetch('module:simplercheckout/views/templates/front/head.tpl');
    }

    // This hook is used for fallback to TAKEOVER CHECKOUT in case the /override/CartController does not work
    // or if a user navigates to default checkout URL
    public function hookDisplayOverrideTemplate($params)
    {
        if (isset($params['controller']) && $params['controller'] instanceof OrderController) {
            if (\Configuration::get(Simpler::TAKEOVER_CHECKOUT)) {
                $trace_id = SimplerCheckout::generateTraceId();
                $checkout_data = SimplerCheckout::buildSimplerCheckoutData($trace_id);
                $simpler_url = SimplerCheckout::getCartRequestRedirectUrl($checkout_data);
                if (empty($simpler_url)) {
                    $simpler_url = SimplerCheckout::buildSimplerCheckoutUrl($trace_id);
                }

                if (!empty($simpler_url)) {
                    \Tools::redirect($simpler_url);
                } else {
                    \PrestaShopLogger::addLog('Cannot redirect to Simpler checkout: empty URL returned from cart request');
                }
            }
        }

        return null;
    }

    public function hookDisplayCartModalFooter(array $params)
    {
        if (array_key_exists('cart', $params)) {
            $coupon = CartPresenter::parseCouponFromCart($params['cart']);
            $products = CartPresenter::parseProductsFromCart($params['cart']);
            return $this->renderButtonTemplate(
                new CartPresenter($this->context, $products, $coupon),
                'cart_modal'
            );
        }
    }

    public function hookDisplayCheckoutSummaryTop(array $params)
    {
        if (array_key_exists('cart', $params)) {
            $coupon = CartPresenter::parseCouponFromCart($params['cart']);
            $products = CartPresenter::parseProductsFromCart($params['cart']);
            return $this->renderButtonTemplate(
                new CartPresenter($this->context, $products, $coupon),
                'checkout_page'
            );
        }
    }

    public function hookDisplayShoppingCart(array $params)
    {
        if (array_key_exists('cart', $params)) {
            $coupon = CartPresenter::parseCouponFromCart($params['cart']);
            $products = CartPresenter::parseProductsFromCart($params['cart']);
            return $this->renderButtonTemplate(
                new CartPresenter($this->context, $products, $coupon),
                'cart_page'
            );
        }
    }

    public function hookDisplayShoppingCartFooter(array $params)
    {
        if (array_key_exists('cart', $params)) {
            $coupon = CartPresenter::parseCouponFromCart($params['cart']);
            $products = CartPresenter::parseProductsFromCart($params['cart']);
            return $this->renderButtonTemplate(
                new CartPresenter($this->context, $products, $coupon),
                'cart_page'
            );
        }
    }

    public function hookDisplayExpressCheckout(array $params)
    {
        if (array_key_exists('cart', $params)) {
            $coupon = CartPresenter::parseCouponFromCart($params['cart']);
            $products = CartPresenter::parseProductsFromCart($params['cart']);
            return $this->renderButtonTemplate(
                new CartPresenter($this->context, $products, $coupon),
                'cart_page'
            );
        }
    }

    public function hookDisplayLeftColumnProduct(array $params)
    {
        if (array_key_exists('product', $params)) {
            return $this->renderButtonTemplate(
                new ProductPresenter($this->context, $params['product']),
                'product_page'
            );
        }
    }

    public function hookDisplayRightColumnProduct(array $params)
    {
        if (array_key_exists('product', $params)) {
            return $this->renderButtonTemplate(
                new ProductPresenter($this->context, $params['product']),
                'product_page'
            );
        }
    }

    public function hookDisplayProductActions(array $params)
    {
        if (array_key_exists('product', $params)) {
            return $this->renderButtonTemplate(
                new ProductPresenter($this->context, $params['product']),
                'product_page'
            );
        }
    }

    public function hookDisplayProductAdditionalInfo(array $params)
    {
        if (array_key_exists('product', $params)) {
            return $this->renderButtonTemplate(
                new ProductPresenter($this->context, $params['product']),
                'product_page'
            );
        }
    }

    public function hookDisplaySimplerProductCheckout(array $params)
    {
        if (array_key_exists('product', $params)) {
            return $this->renderButtonTemplate(
                new ProductPresenter($this->context, $params['product']),
                $params['position'] ?? 'product_page'
            );
        }
    }

    public function hookDisplaySimplerCartCheckout(array $params)
    {
        if (!array_key_exists('cart', $params)) {
            return;
        }
        $products = [];
        $coupon = CartPresenter::parseCouponFromCart($params['cart']);
        $products = CartPresenter::parseProductsFromCart($params['cart']);
        return $this->renderButtonTemplate(
            new CartPresenter($this->context, $products, $coupon),
            $params['position'] ?? 'custom_cart_hook'
        );
    }

    public function hookActionSimplerCheckoutBuildQuote(array $params)
    {
        // Compatibility / COD Modules
        $this->addCodPaymentMethodToQuote($params);

        // Compatibility / Gift Wrap Modules
        $this->addGiftWrapAddonsToQuote($params);
    }

    public function hookActionSimplerCheckoutOrderAddons(array $params)
    {
        // Compatibility / Gift Wrap Modules
        $this->addGiftWrapFeesToOrder($params);
    }

    public function hookActionSimplerCheckoutOrderPayment(array $params)
    {
        // Compatibility / COD Modules
        $this->setCodToOrder($params);

        // Compatibility / Bank Transfer Modules
        $this->setBankTransferToOrder($params);
    }

    public function hookActionSimplerCheckoutOrderStatus(array $params)
    {
        // Compatibility / Async Payment Modules
        $this->setPendingStatusToOrder($params);
    }

    public function hookActionSimplerCheckoutOrderStatusOnAsyncPaymentUpdate(array $params)
    {
        // Compatibility / Async Payment Modules
        $this->filterStatusForPaymentUpdate($params);
    }
    public function hookActionSimplerCheckoutEditableStatusesOnAsyncPaymentUpdate(array $params)
    {
        // Compatibility / Async Payment Modules
        $this->editableStatusesForPaymentUpdate($params);
    }


    public function hookActionSimplerCheckoutSubmitOrder(array $params)
    {
        // Compatibility / COD Modules
        $this->callCodAfterOrderSubmit($params);
    }

    public function hookActionSimplerCheckoutBeforePaymentOptions(array $params)
    {
        // Compatibility / COD Modules
        $this->callCodBeforePaymentOptions($params);
    }

    public function hookActionSimplerCheckoutAfterAddCustomerToQuote(array $params)
    {
        // Compatibility / COD Modules
        $this->callCodAfterAddCustomerToQuote($params['cart']);
    }

    private function renderButtonTemplate(ButtonPresenter $presenter, string $position)
    {
        $appId = Configuration::get(Simpler::APP_ID_KEY);
        if ($appId == '') {
            return '';
        }

        if (!$presenter->shouldRender()) {
            return;
        }

        $do_takeover_checkout = Configuration::get(Simpler::TAKEOVER_CHECKOUT);
        if ($do_takeover_checkout) {
            if (in_array($position, ['cart_page', 'cart_modal', 'checkout_page'])) {
                return;
            }
        }

        $this->context->smarty->assign([
            'appId' => $appId,
            'payload' => $presenter->getSerializedPayload(),
            'position' => $position,
            'locale' => $this->context->language->locale,
            'shopId' => $this->context->shop->id,
        ]);

        return $this->fetch('module:simplercheckout/views/templates/hook/button.tpl');
    }

    public static function generateTraceId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public static function buildSimplerCheckoutUrl(string $trace_id = '')
    {
        $url = '';
        try {
            $context = ContextHelper::getLegacyContext();
            $presenter = new CartPresenter($context, CartPresenter::parseProductsFromCart($context->cart), CartPresenter::parseCouponFromCart($context->cart));
            $endpoint = Simpler::getCheckoutUrl();

            $app_id = Configuration::get(Simpler::APP_ID_KEY);
            $language_iso = $context->language->iso_code;
            $store_id = $context->shop->id;

            $payload = $presenter->getPayload();
            $prd = urlencode(json_encode(array_map(function ($el) {
                return [
                    'id' => $el['product_id'],
                    'qty' => $el['quantity'],
                    'attrs' => $el['attributes'],
                ];
            }, $payload['cart'])));

            $url = $endpoint .
                '?app=' . $app_id .
                '&prd=' . $prd .
                '&cur=' . $payload['currency'] .
                '&cpn=' . $payload['coupon'] .
                '&lang=' . $language_iso .
                '&source=cart_page' .
                '&store=' . $store_id;

            if ($payload['session']) {
                $url .= '&sessid=' . $payload['session'];
            }
            if ($trace_id !== '') {
                $url .= '&traceid=' . $trace_id;
            }
        } catch (Exception $err) {
        }

        return $url;
    }

    public static function buildSimplerCheckoutData($trace_id = null)
    {
        $data = [];
        try {
            $context = ContextHelper::getLegacyContext();
            $presenter = new CartPresenter($context, CartPresenter::parseProductsFromCart($context->cart), CartPresenter::parseCouponFromCart($context->cart));

            $app_id = Configuration::get(Simpler::APP_ID_KEY);
            $language_iso = $context->language->iso_code;
            $store_id = $context->shop->id;

            $payload = $presenter->getPayload();
            $prd = array_map(function ($el) {
                return [
                    'id' => (string) $el['product_id'],
                    'quantity' => (int) $el['quantity'],
                    'attributes' => $el['attributes'],
                ];
            }, $payload['cart']);

            $data = [
                'merchant_id' => $app_id,
                'currency' => $payload['currency'],
                'locale' => $language_iso,
                'items' => json_encode($prd),
                'coupon' => $payload['coupon'],
                'source' => 'cart_page',
                'store_id' => (string) $store_id,
                'trace_id' => $trace_id,
            ];
            if (isset($payload['session']) && !empty($payload['session'])) {
                $data['remote_session_id'] = $payload['session'];
            }
            if (isset($payload['metadata']) && !empty($payload['metadata'])) {
                $data['metadata'] = $payload['metadata'];
            }
        } catch (Exception $err) {
        }

        return $data;
    }

    public static function getCartRequestRedirectUrl(array $data): string
    {
        $url = Simpler::getCartRequestUrl();

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($data),
            CURLOPT_FOLLOWLOCATION => false,
        ]);

        $response = curl_exec($ch);
        $info = curl_getinfo($ch);

        if ($info['http_code'] == 303 || $info['http_code'] == 302) {
            preg_match('/^Location:\s+(.*)$/mi', $response, $matches);
            $location = trim($matches[1]);
            curl_close($ch);
            return $location;
        }

        // The request did not result in a redirect — something went wrong.
        $headerSize = $info['header_size'];
        $body = substr($response, $headerSize);
        curl_close($ch);
        PrestaShopLogger::addLog('Cannot redirect to Simpler checkout: ' . $body);
        return '';
    }

    private function displayMissingCredentialsWarning()
    {
        if (!Configuration::get(Simpler::APP_ID_KEY) || !Configuration::get(Simpler::APP_PASSWORD_KEY)) {
            $this->warning = $this->l('You need to populate both App Id & Password to complete the integration');
        }
    }

    private function uninstallOldOverride()
    {
        $destination = _PS_OVERRIDE_DIR_ . 'controllers/front/CartController.php';

        if (file_exists($destination)) {
            $searchString = '\Simpler\Checkout\Simpler::TAKEOVER_CHECKOUT';
            $content = file_get_contents($destination);
            if (strpos($content, $searchString) !== false) {
                unlink($destination);
                $this->clearCache();
            }
        }

        return true;
    }

    private function createTable(): bool
    {
        return $this->db->execute(OrderTable::create());
    }

    private function clearCache()
    {
        \Tools::clearCache();
        @unlink(_PS_CACHE_DIR_ . 'class_index.php');
    }
}
