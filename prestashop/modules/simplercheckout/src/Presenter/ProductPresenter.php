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

namespace Simpler\Checkout\Presenter;

if (!defined('_PS_VERSION_')) {
    exit;
}

use PrestaShop\PrestaShop\Adapter\Presenter\Product\ProductLazyArray;

class ProductPresenter extends ButtonPresenter
{
    /** @var mixed */
    private $product;

    public function __construct($context, $product)
    {
        parent::__construct($context);
        $this->product = $product;
    }

    protected function getProducts()
    {
        if (is_a($this->product, ProductLazyArray::class)) {
            return [
                [
                    'id_product' => $this->product->getId(),
                    'quantity_available' => $this->product->getArrayCopy()['quantity_all_versions'],
                    'allow_oosp' => $this->product->getArrayCopy()['allow_oosp'],
                ],
            ];
        } else {
            return [
                [
                    'id_product' => $this->product['id'],
                    'quantity_available' => $this->product['quantity_all_versions'],
                    'allow_oosp' => $this->product['allow_oosp'],
                ],
            ];
        }
    }

    public function getCoupon()
    {
        return null;
    }
}
