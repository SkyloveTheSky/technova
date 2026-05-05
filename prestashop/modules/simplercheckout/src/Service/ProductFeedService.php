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

use Simpler\Checkout\Helper\ContextHelper;
use Simpler\Checkout\Helper\ProductHelper;

class ProductFeedService
{
    public function getPage($page, $perPage, $shopId)
    {
        $context = ContextHelper::getLegacyContext();
        $products = \Product::getProducts(
            $context->language->id,
            ($page - 1) * $perPage,
            $perPage,
            'id_product', // order by
            'asc',
            false, // not get all products (respects active/visibility)
            true  // only active products
        );

        $arr = [];
        foreach ($products as $p) {
            $details = ProductHelper::getProductDetails($p, $context->language->id, $shopId);
            $arr[] = $details;
        }

        return [
            'products' => $arr,
            'page' => (int) $page,
            'per_page' => (int) $perPage,
        ];
    }
}
