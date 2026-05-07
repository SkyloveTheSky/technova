<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Comparison page controller.
 *
 * URL: /module/technova_compare/compare
 */
class Technova_compareCompareModuleFrontController extends ModuleFrontController
{
    /**
     * Render comparison page.
     */
    public function initContent(): void
    {
        parent::initContent();

        $sessionManager = new CompareSessionManager();
        $cookieManager = new CompareCookieManager();
        $repository = new CompareRepository();

        $ids = array_unique(array_merge($sessionManager->getProducts(), $cookieManager->getProducts()));

        if ($this->context->customer->isLogged()) {
            $ids = array_unique(array_merge($ids, $repository->getCustomerProducts((int) $this->context->customer->id)));
        }

        $max = (int) Configuration::get('TECHNOVA_COMPARE_MAX_PRODUCTS');
        $ids = array_slice(array_values(array_map('intval', $ids)), 0, max(0, $max));

        $compareUrl = $this->context->link->getModuleLink($this->module->name, 'compare', [], true);

        if (empty($ids)) {
            $this->context->smarty->assign([
                'empty_comparison' => true,
                'compare_url' => $compareUrl,
            ]);

            $this->setTemplate('module:technova_compare/views/templates/front/compare.tpl');
            return;
        }

        $idLang = (int) $this->context->language->id;
        $products = [];
        $loadedIds = [];

        foreach ($ids as $idProduct) {
            try {
                $products[] = (new CompareProduct((int) $idProduct, $idLang))->toArray();
                $loadedIds[] = $idProduct;
            } catch (Throwable $e) {
                // ignore invalid products
            }
        }

        if (empty($products)) {
            $this->context->smarty->assign([
                'empty_comparison' => true,
                'products' => [],
                'comparison' => [],
                'csrf_token' => (string) Tools::getToken(false),
                'compare_url' => $compareUrl,
            ]);

            $this->setTemplate('module:technova_compare/views/templates/front/compare.tpl');
            return;
        }

        $featureBuilder = new CompareFeatureBuilder();
        $comparison = $featureBuilder->compareFeatureValues($featureBuilder->getProductsFeatures($loadedIds));
        $comparison = $featureBuilder->highlightDifferences($comparison);

        $this->context->smarty->assign([
            'empty_comparison' => empty($products),
            'products' => $products,
            'comparison' => $comparison,
            'csrf_token' => (string) Tools::getToken(false),
            'compare_url' => $compareUrl,
        ]);

        $this->setTemplate('module:technova_compare/views/templates/front/compare.tpl');
    }
}
