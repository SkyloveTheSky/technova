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

namespace Simpler\Checkout\Compatibility;

use Simpler\Checkout\Helper\ContextHelper;

if (!defined('_PS_VERSION_')) {
    exit;
}

trait DiscountModules
{
    // Button hooks
    public static function disableAllDiscounts($cart)
    {
        CompatQuantityDiscountPro::disableDiscounts($cart);
    }

    public static function enableAllDiscounts($cart)
    {
        CompatQuantityDiscountPro::enableDiscounts($cart);
    }

    // Quote + order hooks
    public static function callDiscountModulesBeforeAddToCart($cart, $product, $combinationId, $customizationId = false)
    {
        $added = false;
        $added |= CompatQuantityDiscountPro::beforeAddToCart($cart, $product, $combinationId, $customizationId);

        return $added;
    }

    // Quote + order hooks
    public static function callDiscountModulesBeforeAddCoupon($cart, $cartRule, $context)
    {
        $added = false;
        $added |= CompatQuantityDiscountPro::beforeAddCoupon($cart, $cartRule, $context);

        return $added;
    }

    public function applyMetaDataToDiscountModules($metadata)
    {
        if (isset($metadata['seosa_sda'])) {
            $module = \Module::getInstanceByName('seosadiscountautomatic');
            if ($module && $module->active) {
                ContextHelper::setCookie('sda_secret', $metadata['seosa_sda']);
            }
        }
    }

    public function hookActionSimplerCheckoutAddExtraDataToPayload($params)
    {
        $module = \Module::getInstanceByName('seosadiscountautomatic');
        if ($module && $module->active) {
            if ($sda_secret = ContextHelper::getCookie('sda_secret')) {
                $params['metadata']['seosa_sda'] = $sda_secret;
            }
        }
    }
}

class CompatQuantityDiscountPro
{
    public static function beforeAddToCart($cart, $product, $combinationId, $customizationId = false)
    {
        if (!\Module::isEnabled('quantitydiscountpro')) {
            return false;
        }

        return self::add2cart($cart, $product, $combinationId, $customizationId);
    }

    public static function beforeAddCoupon($cart, $cartRule, $context)
    {
        if (!\Module::isEnabled('quantitydiscountpro')) {
            return false;
        }

        return self::PCPCombinationsToCart($cart, $cartRule, $context);
    }

    // Helper function for QuantityDiscountPro, it backtraces a function called 'add2cart' in order to work.
    // This function used to auto-applying discounts
    private static function add2cart($cart, $product, $combinationId, $customizationId = false)
    {
        /* @var Cart $cart */
        \Cache::clean('QuantityDiscountRule::groupProducts_' . $cart->id . '_*');
        \Cache::clean('QuantityDiscountRule::validateQuantityDiscountRuleConditions_*');
        \Cache::clean('QuantityDiscountRule::filterProducts_*');

        return $cart->updateQty(
            $product['quantity'],
            $product['id'],
            $combinationId,
            $customizationId
        );
    }

    // Helper function for QuantityDiscountPro, it backtraces a function called 'PCPCombinationsToCart' in order to work.
    // This function is used to coupon discounts
    private static function PCPCombinationsToCart($cart, $cartRule, $context)
    {
        try {
            $cart->addCartRule($cartRule->id);
            return true;
        } catch (\Exception $e) {
            // ignore error
        }
        return false;
    }

    public static function disableDiscounts($cart)
    {
        if (!\Module::isEnabled('quantitydiscountpro')) {
            return false;
        }

        if (!class_exists('QuantityDiscountPro')) {
            return false;
        }

        $cart_rules = [];
        $cart_rules_array = $cart->getCartRules(\CartRule::FILTER_ACTION_ALL, false);
        foreach ($cart_rules_array as $value) {
            $cart_rules[] = $value['id_cart_rule'];
        }

        $module = new \QuantityDiscountPro();
        $quantity_discount_cart_rules = $module->getQuantityDiscountCartRules((int) $cart->id);

        if (count($cart_rules) > 0 and count($quantity_discount_cart_rules) > 0) {
            foreach ($quantity_discount_cart_rules as $quantity_discount_cart_rule) {
                if (in_array($quantity_discount_cart_rule['id_cart_rule'], $cart_rules)) {
                    \QuantityDiscountRule::removeQuantityDiscountCartRule($quantity_discount_cart_rule['id_cart_rule'], $cart->id);
                }
            }
        }

        return true;
    }

    public static function enableDiscounts($cart)
    {
        if (!\Module::isEnabled('quantitydiscountpro')) {
            return false;
        }

        if (!class_exists('QuantityDiscountPro') || !class_exists('QuantityDiscountRule')) {
            return false;
        }

        ContextHelper::setVariablesToLegacyContext(['cart' => $cart]);

        $rule = new \QuantityDiscountRule();
        $rule->createAndRemoveRules();

        \CartRule::autoAddToCart(ContextHelper::getLegacyContext());

        return true;
    }
}
