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

namespace Simpler\Checkout\Helper;

if (!defined('_PS_VERSION_')) {
    exit;
}

use Simpler\Checkout\Service\Money;

class ProductHelper
{
    public static function getProductDetails($p, $langId, $shopId, $priceForQuantity = 1)
    {
        if (!is_a($p, 'Product')) {
            $p = new \Product($p['id_product'], true, $langId, $shopId);
        }

        return [
            'id' => (string) $p->id,
            'title' => $p->name,
            'stock' => ProductHelper::getProductStock($p->id, null, $shopId),
            'sku' => $p->reference,
            'description' => $p->description,
            'image_url' => ProductHelper::getImagePath($p, $langId),
            'price_cents' => Money::toCents($p->getPrice(true, null, 2, null, false, true, $priceForQuantity)),
            'shippable' => !$p->is_virtual,
            'categories' => ProductHelper::getCategoryNames($p, $langId),
            'variations' => ProductHelper::getProductVariations($p, $langId, $shopId),
            'options' => ProductHelper::getProductOptions($p, $langId),
        ];
    }

    public static function getProductVariations(\Product $product, $langId, $shopId)
    {
        $variations = [];
        $combinations = $product->getAttributeCombinations($langId);

        $attributesByCombinationId = [];
        foreach ($combinations as $c) {
            $attributesByCombinationId[$c['id_product_attribute']][] = [
                $c['id_attribute_group'] => $c['id_attribute'],
            ];
        }

        foreach ($combinations as $c) {
            $cid = $c['id_product_attribute'];
            if (isset($variations[$cid])) {
                continue;
            }

            $combination = new \Combination($cid, $langId, $shopId);
            $attributes = [];
            foreach ($attributesByCombinationId[$cid] as $attr) {
                $key = key($attr);
                $attributes[$key] = (string) $attr[$key];
            }

            $title = $product->name;
            foreach ($product->getAttributesResume($langId) as $resume) {
                if ($resume['id_product_attribute'] == $combination->id && isset($resume['attribute_designation'])) {
                    $title = $product->name . ': ' . $resume['attribute_designation'];
                }
            }

            $variations[$combination->id] = [
                'id' => (string) $product->id,
                'attributes' => $attributes,
                'title' => $title,
                'stock' => ProductHelper::getProductStock($product->id, $combination->id),
                'sku' => $combination->reference,
                'description' => $product->description,
                'image_url' => ProductHelper::getImagePath($product, $langId, $combination->id),
                'price_cents' => Money::toCents($product->getPrice(true, $combination->id, 2, null, false, true, 1)),
                'shippable' => !$product->is_virtual,
            ];
        }

        return array_values($variations);
    }

    public static function getProductOptions(\Product $product, $langId)
    {
        $options = [];
        $combinations = $product->getAttributeCombinations($langId);
        foreach ($combinations as $c) {
            $id = $c['id_attribute_group'];
            $option = $options[$id] ?? [];
            $option['id'] = $c['id_attribute_group'];
            $option['title'] = $c['group_name'];
            $option['values'][$c['id_attribute']] = [
                'id' => $c['id_attribute'],
                'title' => $c['attribute_name'],
            ];
            $options[$id] = $option;
        }

        foreach ($options as &$o) {
            $o['values'] = array_values($o['values']);
        }

        return array_values($options);
    }

    public static function getProductStock($productId, $combinationId = null, $shopId = null)
    {
        // 0 = deny, 1 = allow, 2 = use shop default
        $outOfStockFlag = (int) \Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue(
            'SELECT out_of_stock FROM ' . _DB_PREFIX_ . 'stock_available WHERE
                id_product = "' . pSQL($productId) . '"'
                . ($combinationId ? ' AND id_product_attribute = "' . pSQL($combinationId) . '" ' : '')
                . ($shopId ? ' AND id_shop = "' . pSQL($shopId) . '" ' : '')
        );

        if ($outOfStockFlag === 2) {
            $outOfStockFlag = (int) \Configuration::get('PS_ORDER_OUT_OF_STOCK');
        }

        if ($outOfStockFlag === 1) {
            return -1;
        }

        return \StockAvailable::getQuantityAvailableByProduct(
            $productId,
            $combinationId,
            $shopId
        );
    }

    /**
     * @param \Product $product
     */
    public static function getCategoryNames($product, $langId)
    {
        $cats = \Product::getProductCategoriesFull($product->id, $langId);

        return array_column($cats, 'name');
    }

    public static function getImagePath($product, $langId, $combinationId = null)
    {
        $imageId = null;

        if ($combinationId !== null) {
            $images = $product->getCombinationImages($langId);
            if (isset($images[$combinationId][0]['id_image'])) {
                $imageId = $images[$combinationId][0]['id_image'];
            }
        }

        if (!$imageId) {
            $cover = \Product::getCover($product->id);
            if (isset($cover['id_image'])) {
                $imageId = $cover['id_image'];
            }
        }

        return ContextHelper::getLink()->getImageLink($product->link_rewrite, $imageId);
    }
}
