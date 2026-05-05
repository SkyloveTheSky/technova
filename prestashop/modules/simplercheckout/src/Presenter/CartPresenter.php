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

use Simpler\Checkout\Compatibility\DiscountModules;
use Simpler\Checkout\Helper\ContextHelper;

class CartPresenter extends ButtonPresenter
{
    use DiscountModules;

    private $products;
    private $coupon;

    public function __construct(\Context $context, array $products, $coupon = null)
    {
        parent::__construct($context);
        $this->products = $products;
        $this->coupon = $coupon;
    }

    public function getProducts()
    {
        return array_filter($this->products, function ($el) {
            if (isset($el['is_gift'])) {
                return !$el['is_gift'];
            }

            return true;
        });
    }

    public function getCoupon()
    {
        return $this->coupon;
    }

    public static function parseCouponFromCart($cart)
    {
        $cartRules = [];
        if (is_object($cart) && method_exists($cart, 'getCartRules')) {
            $cartRules = $cart->getCartRules();
        } elseif (is_array($cart) && isset($cart['vouchers'])) {
            if (isset($cart['vouchers']['added']) && !empty($cart['vouchers']['added'])) {
                $cartRules = $cart['vouchers']['added'];
            }
        } else {
            $context = ContextHelper::getLegacyContext();
            $cartRules = (new \Cart($context->cart->id))->getCartRules();
        }

        $codes = [];
        if (!empty($cartRules)) {
            foreach ($cartRules as $rule) {
                if (is_array($rule) && isset($rule['code']) && !empty($rule['code'])) {
                    $codes[] = $rule['code'];
                }
            }
        }

        if (empty($codes)) {
            return null;
        }

        return implode(',', $codes);
    }

    public static function parseProductsFromCart($cart)
    {
        $products = [];
        $cart_obj = null;
        if (is_object($cart) && method_exists($cart, 'getProductsWithSeparatedGifts')) {
            $cart_obj = $cart;
        } elseif (is_array($cart) && array_key_exists('products', $cart)) {
            $context = ContextHelper::getLegacyContext();
            $cart_obj = $context->cart;
        }

        if ($cart_obj) {
            self::disableAllDiscounts($cart_obj);
            $products = $cart_obj->getProductsWithSeparatedGifts();
            self::enableAllDiscounts($cart_obj);
        }

        return $products;
    }
}
