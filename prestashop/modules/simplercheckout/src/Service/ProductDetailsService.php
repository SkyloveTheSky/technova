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

namespace Simpler\Checkout\Service;

if (!defined('_PS_VERSION_')) {
    exit;
}

use PrestaShop\PrestaShop\Adapter\Entity\Combination;
use Simpler\Checkout\Compatibility\GiftCardModules;
use Simpler\Checkout\Helper\ProductHelper;

class ProductDetailsService
{
    use GiftCardModules;

    /**
     * @see Product::hasCombinations()
     *
     * @var bool
     */
    private $hasCombinations = false;
    /**
     * @see Product::getAttributeCombinations()
     *
     * @var array
     */
    private $attributeCombinations = [];
    /**
     * @see Product::getAttributesResume()
     *
     * @var array
     */
    private $attributesResume = [];
    private $langId = 0;
    private $shopId = 0;
    private $currency;
    /**
     * @var \Product
     */
    private $product;
    private $selectedProduct = [];

    /**
     * @throws \Exception
     */
    public function getMultiple(array $selectedProducts, $currency, $shopId): array
    {
        $results = [];
        foreach ($selectedProducts as $selectedProduct) {
            $results[] = $this->get($selectedProduct, $currency, $shopId);
        }

        return $results;
    }

    /**
     * @throws \Exception
     */
    public function get(array $selectedProduct, $currency, $shopId): array
    {
        // Todo: figure out how to use this
        $this->currency = $currency;
        $this->attributeCombinations = [];
        $this->langId = $this->getLangId();
        $this->shopId = $shopId;
        $this->selectedProduct = $selectedProduct;
        $this->product = $this->getPrestaShopProduct();
        $this->hasCombinations = $this->product->hasCombinations();
        $hasSelectedAttributes = false;
        if (isset($this->selectedProduct['attributes']) && !empty($this->selectedProduct['attributes'])) {
            CartService::cleanCustomizationAttributes($this->selectedProduct['attributes']);
            self::callGiftCardModulesCleanProductAttributes($this->selectedProduct['attributes']);
            $hasSelectedAttributes = !empty($this->selectedProduct['attributes']);
        }

        if (!$this->hasCombinations) {
            if (!$hasSelectedAttributes) {
                return ProductHelper::getProductDetails($this->product, $this->langId, $this->shopId, $this->selectedProduct['quantity']);
            }
            throw new \Exception("Product doesn't have any combinations. Can't match selected attributes.");
        }

        return !$hasSelectedAttributes
            ? ProductHelper::getProductDetails($this->product, $this->langId, $this->shopId, $this->selectedProduct['quantity'])
            : $this->variationProduct();
    }

    protected function getLangId(): int
    {
        return (int) \Configuration::get('PS_LANG_DEFAULT');
    }

    protected function getPrestaShopProduct(): \Product
    {
        return new \Product($this->selectedProduct['id'], true, $this->langId, $this->shopId);
    }

    protected function response(
        $title,
        $stock,
        $image,
        $price,
        $attributes = [],
        $variations = [],
        $options = [],
        $titledAttributes = []
    ): array {
        $response = [
            'id' => (string) $this->product->id,
            'title' => $title,
            'stock' => $stock,
            'sku' => $this->product->reference,
            'description' => $this->product->description,
            'image_url' => $image,
            'price_cents' => $price,
            'shippable' => !$this->product->is_virtual,
        ];

        if ($attributes) {
            $response['attributes'] = $attributes;
        }

        if ($variations) {
            $response['variations'] = $variations;
        }

        if ($options) {
            $response['options'] = $options;
        }

        if ($titledAttributes) {
            $response['titled_attributes'] = $titledAttributes;
        }

        return $response;
    }

    protected function getProductCoverImageId()
    {
        return \Product::getCover($this->product->id)['id_image'];
    }

    protected function getPrice($combination = null): int
    {
        return Money::toCents($this->product->getPrice(
            true,
            $combination ? $combination->id : null,
            2,
            null,
            false,
            true,
            $this->selectedProduct['quantity']
        ));
    }

    /**
     * @throws \Exception
     */
    protected function variationProduct(): array
    {
        $combination = $this->getPrestaShopCombination($this->getSelectedCombinationId());

        return $this->response(
            $this->getCombinationTitle($combination->id),
            ProductHelper::getProductStock($this->product->id, $combination->id, $this->shopId),
            ProductHelper::getImagePath($this->product, $this->langId, $combination->id),
            $this->getPrice($combination),
            $this->selectedProduct['attributes'],
            [],
            [],
            $this->getTitledAttributes()
        );
    }

    protected function getTitledAttributes(): array
    {
        $titledAttributes = [];

        foreach ($this->selectedProduct['attributes'] as $groupId => $attributeId) {
            foreach ($this->getAttributeCombinations() as $combination) {
                if ($combination['id_attribute_group'] == $groupId && $combination['id_attribute'] == $attributeId) {
                    $titledAttributes[$combination['group_name']] = $combination['attribute_name'];
                }
            }
        }

        return $titledAttributes;
    }

    protected function getPrestaShopCombination($id): Combination
    {
        return new Combination($id, $this->langId, $this->shopId);
    }

    /**
     * Find the id of the combination product based on the selected attributes.
     *
     * @return int|string|null
     *
     * @throws \Exception
     */
    protected function getSelectedCombinationId()
    {
        $matches = [];
        // Iterate through selected attributes and all available attributes.
        // Hold in $matches array the combination id (key) and how many of the available attributes it matched (value).
        // In the end the key with the highest value will be the selected combination id.
        foreach ($this->selectedProduct['attributes'] as $groupId => $attributeId) {
            foreach ($this->getAttributeCombinations() as $combination) {
                if ($combination['id_attribute_group'] == $groupId && $combination['id_attribute'] == $attributeId) {
                    $matches[$combination['id_product_attribute']]
                        = isset($matches[$combination['id_product_attribute']])
                        ? $matches[$combination['id_product_attribute']] + 1
                        : 1;
                }
            }
        }
        // Sort matches by value in DESC order. The combination that matched all selected attributes will be first.
        uasort($matches, function ($a, $b) {
            return $b - $a;
        });

        // array_key_first is PHP 7.3+
        foreach ($matches as $key => $val) {
            $matchedCombinationId = $key;
            break;
        }
        if (sizeof($matches) == 0 || sizeof($this->selectedProduct['attributes']) != $matches[$matchedCombinationId]) {
            throw new \Exception('No product found that matches selected attributes');
        }

        return $matchedCombinationId;
    }

    protected function getCombinationTitle($combinationId): string
    {
        foreach ($this->getAttributesResume() as $attributeResume) {
            if ($attributeResume['id_product_attribute'] == $combinationId) {
                return $this->product->name . ': ' . $attributeResume['attribute_designation'];
            }
        }

        return $this->product->name;
    }

    protected function getAttributesResume(): array
    {
        return $this->attributesResume
            ?: $this->attributesResume
            = $this->product->getAttributesResume($this->langId);
    }

    protected function getAttributeCombinations(): array
    {
        if (!$this->hasCombinations) {
            return [];
        }

        return $this->attributeCombinations
            ?: $this->attributeCombinations
            = $this->product->getAttributeCombinations($this->langId);
    }
}
