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

use Simpler\Checkout\Service\Money;

if (!defined('_PS_VERSION_')) {
    exit;
}

trait GiftWrapModules
{
    protected function addGiftWrapAddonsToQuote(array &$params)
    {
        if (!array_key_exists('quotes', $params)) {
            return;
        }

        $giftWrappingEnabled = (bool) \Configuration::get('PS_GIFT_WRAPPING');
        if ($giftWrappingEnabled) {
            $giftWrappingPrice = (float) \Configuration::get('PS_GIFT_WRAPPING_PRICE');
            $giftWrappingTax = (int) \Configuration::get('PS_GIFT_WRAPPING_TAX_RULES_GROUP');
            $netCents = Money::toCents($giftWrappingPrice);
            $taxCents = 0;
            $totalCents = Money::toCents($giftWrappingPrice);
            if ($giftWrappingTax && isset($params['cart']) && $params['cart']->id_address_delivery) {
                $taxManager = \TaxManagerFactory::getManager(new \Address($params['cart']->id_address_delivery), $giftWrappingTax);
                $taxCalculator = $taxManager->getTaxCalculator();
                $giftWrappingPriceWithTax = $taxCalculator->addTaxes($giftWrappingPrice);
                $taxCents = Money::toCents($giftWrappingPriceWithTax - $giftWrappingPrice);
                $totalCents = Money::toCents($giftWrappingPriceWithTax);
            }
            $giftWrappingAddon = [
                'type' => 'GIFT_WRAP',
                'support_message' => false,
                'options' => [
                    [
                        'id' => '1',
                        'label' => null,
                        'image' => null,
                        'net_cents' => $netCents,
                        'tax_cents' => $taxCents,
                        'total_cents' => $totalCents,
                    ],
                ],
            ];
            $params['quotes'][0]['addons'][] = $giftWrappingAddon;
        }
    }

    protected function addGiftWrapFeesToOrder(array &$params)
    {
        if (!array_key_exists('order_request', $params)) {
            return;
        }

        if (!array_key_exists('addons', $params['order_request'])) {
            return;
        }

        if (!array_key_exists('cart', $params)) {
            return;
        }

        $cart = $params['cart'];
        $addons = $params['order_request']['addons'];
        foreach ($addons as $addon) {
            if ($addon['type'] == 'GIFT_WRAP') {
                $giftWrappingEnabled = (bool) \Configuration::get('PS_GIFT_WRAPPING');
                if ($giftWrappingEnabled) {
                    $cart->gift = true;
                    if (isset($addon['message']) && !empty($addon['message'])) {
                        $cart->gift_message = $addon['message'];
                    }
                    $cart->update();
                }
            }
        }
    }
}
