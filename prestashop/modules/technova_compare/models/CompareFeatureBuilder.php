<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Class CompareFeatureBuilder
 * Builds and formats product features for comparison display
 */
class CompareFeatureBuilder
{
    /**
     * @var Context
     */
    private Context $context;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->context = Context::getContext();
    }

    /**
     * Get all features for given products
     */
    public function getProductsFeatures(array $productIds): array
    {
        if (empty($productIds)) {
            return [];
        }

        $idLang = (int) $this->context->language->id;
        $features = [];

        foreach ($productIds as $idProduct) {
            $features[$idProduct] = $this->getFeaturesByProduct((int) $idProduct, $idLang);
        }

        return $features;
    }

    /**
     * Get features for a single product
     */
    private function getFeaturesByProduct(int $idProduct, int $idLang): array
    {
        $sql = 'SELECT fp.id_feature, fl.name, fv.id_feature_value, fvl.value
                FROM ' . _DB_PREFIX_ . 'feature_product fp
                INNER JOIN ' . _DB_PREFIX_ . 'feature_lang fl ON fp.id_feature = fl.id_feature AND fl.id_lang = ' . (int) $idLang . '
                LEFT JOIN ' . _DB_PREFIX_ . 'feature_value fv ON fp.id_feature_value = fv.id_feature_value
                LEFT JOIN ' . _DB_PREFIX_ . 'feature_value_lang fvl ON fv.id_feature_value = fvl.id_feature_value AND fvl.id_lang = ' . (int) $idLang . '
                WHERE fp.id_product = ' . (int) $idProduct . '
                ORDER BY fl.name ASC';

        $results = Db::getInstance()->executeS($sql);

        if (!$results) {
            return [];
        }

        return $this->formatFeatures($results);
    }

    /**
     * Format features array
     */
    private function formatFeatures(array $results): array
    {
        $features = [];

        foreach ($results as $row) {
            $featureId = (int) $row['id_feature'];
            if (!isset($features[$featureId])) {
                $features[$featureId] = [
                    'name' => $row['name'],
                    'values' => [],
                ];
            }

            if ($row['value']) {
                $features[$featureId]['values'][] = $row['value'];
            }
        }

        return $features;
    }

    /**
     * Get all unique features across multiple products
     */
    public function getUnifiedFeatures(array $productIds): array
    {
        if (empty($productIds)) {
            return [];
        }

        $idLang = (int) $this->context->language->id;
        $sql = 'SELECT DISTINCT fp.id_feature, fl.name
                FROM ' . _DB_PREFIX_ . 'feature_product fp
                INNER JOIN ' . _DB_PREFIX_ . 'feature_lang fl ON fp.id_feature = fl.id_feature AND fl.id_lang = ' . (int) $idLang . '
                WHERE fp.id_product IN (' . implode(',', array_map('intval', $productIds)) . ')
                ORDER BY fl.name ASC';

        return Db::getInstance()->executeS($sql) ?: [];
    }

    /**
     * Compare feature values across products
     */
    public function compareFeatureValues(array $productFeatures): array
    {
        $comparison = [];
        $allFeatureIds = [];

        // Collect all feature IDs
        foreach ($productFeatures as $features) {
            $allFeatureIds = array_unique(array_merge($allFeatureIds, array_keys($features)));
        }

        // Build comparison table
        foreach ($allFeatureIds as $featureId) {
            $featureData = [
                'name' => '',
                'products' => [],
            ];

            foreach ($productFeatures as $idProduct => $features) {
                if (isset($features[$featureId])) {
                    if (!$featureData['name']) {
                        $featureData['name'] = $features[$featureId]['name'];
                    }
                    $featureData['products'][$idProduct] = $features[$featureId]['values'];
                } else {
                    $featureData['products'][$idProduct] = [];
                }
            }

            $comparison[] = $featureData;
        }

        return $comparison;
    }

    /**
     * Highlight differences in features
     */
    public function highlightDifferences(array $comparison): array
    {
        foreach ($comparison as &$feature) {
            $values = [];
            foreach ($feature['products'] as $productValues) {
                $values = array_merge($values, $productValues);
            }

            $uniqueValues = array_unique($values);
            $feature['hasDifferences'] = count($uniqueValues) > 1;

            foreach ($feature['products'] as $idProduct => &$productValues) {
                $feature['products'][$idProduct] = [
                    'values' => $productValues,
                    'highlight' => $feature['hasDifferences'],
                ];
            }
            unset($productValues);
        }

        return $comparison;
    }
}
