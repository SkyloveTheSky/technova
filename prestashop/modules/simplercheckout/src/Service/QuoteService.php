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

use Simpler\Checkout\Compatibility\CodModules;
use Simpler\Checkout\Compatibility\DiscountModules;
use Simpler\Checkout\Compatibility\PickupPointsModules;
use Simpler\Checkout\Exception\InapplicableCouponException;
use Simpler\Checkout\Exception\UnshippableLocationException;
use Simpler\Checkout\Helper\ContextHelper;
use Simpler\Checkout\Simpler;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class QuoteService
{
    use CodModules;
    use PickupPointsModules;
    use DiscountModules;

    /** @var \Context */
    private $context;
    private $cart;

    /**
     * @throws \PrestaShopException
     */
    public function get(array $products, array $address, $email, $coupon, $currency, $shopId, $metadata): array
    {
        \ObjectModel::disableCache();
        $this->context = ContextHelper::getLegacyContext();
        $this->cart = new \Cart();
        ContextHelper::setVariablesToLegacyContext(['cart' => $this->cart]);
        $this->cart->id_currency = CartService::getCurrency($currency, $shopId)->id;
        $this->cart->id_lang = ContextHelper::getLanguageId();
        ContextHelper::setVariablesToLegacyContext([
            'currency' => new \Currency($this->cart->id_currency),
            'language' => new \Language($this->cart->id_lang),
            'shop' => new \Shop($shopId),
        ]);
        $this->applyMetaDataToDiscountModules($metadata);

        // Cart must be saved before adding anything to it
        $this->cart->save();
        try {
            $this->addCustomer($this->cart, $email);
            \Hook::exec('actionSimplerCheckoutAfterAddCustomerToQuote', ['cart' => &$this->cart]);
            ContextHelper::setVariablesToLegacyContext(['customer' => new \Customer($this->cart->id_customer)]);
            CartService::addProducts($this->cart, $products);

            $couponAdded = CartService::addCoupon($this->cart, $coupon);
            $deliveryOptions = [];
            if ($address && !$this->cart->isVirtualCart()) {
                $country = $this->setAddress($this->cart, $address, $shopId);
                $deliveryOptions = $this->getDeliveryOptions($this->cart, $country);
            }
            $this->cart->save();

            $products = $this->getCartProducts($this->cart, $products);

            return $this->buildQuotes($this->cart, $products, $deliveryOptions, $coupon, $couponAdded);
        } finally {
            if ($this->cart->id_guest != 0) {
                $guest = new \Guest($this->cart->id_guest);
                $guest->delete();
            }
            if ($this->cart->id_address_delivery != 0) {
                if (\Configuration::get(Simpler::EXPERIMENTAL_SPEEDUP_SKIP_OBJECT_MODEL_UPDATES)) {
                    $this->experimentalDeleteAddress((int) $this->cart->id_address_delivery);
                } else {
                    $cartAddress = new \Address($this->cart->id_address_delivery);
                    $cartAddress->delete();
                }
            }
            $this->cart->delete();
        }
    }

    /**
     * @param int $address_id
     */
    protected function experimentalDeleteAddress(int $address_id)
    {
        $sql = 'UPDATE ' . _DB_PREFIX_ . 'cart
                    SET id_address_delivery = 0
                    WHERE id_address_delivery = ' . pSQL((string) $address_id);
        \Db::getInstance()->execute($sql);
        $sql = 'UPDATE ' . _DB_PREFIX_ . 'cart
                    SET id_address_invoice = 0
                    WHERE id_address_invoice = ' . pSQL((string) $address_id);
        \Db::getInstance()->execute($sql);
        \Db::getInstance()->delete('address', 'id_address = ' . pSQL((string) $address_id));
        \Cache::clean('objectmodel_Address_' . (string) $address_id . '_*');
    }

    /**
     * @throws BadRequestHttpException
     * @throws \PrestaShopException
     */
    protected function addCustomer(\Cart $cart, $email)
    {
        if (!$email) {
            return;
        }
        $id = \Customer::customerExists($email, true);
        if ($id === false) {
            throw new BadRequestHttpException("email '$email' is invalid");
        }

        if ($id !== 0) {
            $cart->id_customer = $id;
        } else {
            $guest = new \Guest();
            $valid = $guest->add();
            $cart->id_guest = $guest->id;
        }
    }

    private function setAddress(\Cart $cart, array $address, $shopId)
    {
        $country = CartService::getCountry($address['country'], $shopId);
        $address = CartService::createAddress(
            $address['first_name'] ?? 'Simpler',
            $address['last_name'] ?? 'Simpler',
            $address['street'],
            $address['postcode'],
            $address['region'] ?? 0,
            $address['city'],
            $country,
            $address['phone'] ?? '1234567890',
            $cart->id_customer,
            $address['dni'] ?? 'unavailable'
        );
        CartService::addAddress($cart, $address);

        return $country;
    }

    /**
     * @throws \PrestaShopException
     */
    protected function getDeliveryOptions(\Cart $cart, \Country $country): array
    {
        $address = new \Address($cart->id_address_delivery);

        if ($address->id_state) {
            $state = new \State($address->id_state);
            if (!$state->active) {
                $deliveryOptions = [];
            } else {
                $deliveryOptions = $cart->getDeliveryOptionList($country, true);
            }
        } else {
            $deliveryOptions = $cart->getDeliveryOptionList($country, true);
        }

        if (empty($deliveryOptions)) {
            throw new UnshippableLocationException("no delivery options found for '$country->iso_code'");
        }

        $deliveryOptions = $deliveryOptions[key($deliveryOptions)];
        \Hook::exec(
            'actionFilterDeliveryOptionList',
            [
                'delivery_option_list' => &$deliveryOptions,
            ]
        );

        return $deliveryOptions;
    }

    private function getCartProducts(\Cart $cart, array $products = [])
    {
        $pricedProducts = [];
        $indexedProducts = [];
        foreach ($products as $product) {
            if (array_key_exists('attributes', $product) && $product['attributes']) {
                $indexedProducts[$product['id'] . join('_', $product['attributes'])] = $product;
            } else {
                $indexedProducts[$product['id']] = $product;
            }
        }

        foreach ($cart->getProducts() as $product) {
            $netSubtotal = $product['price_without_reduction_without_tax'] ?? $product['price_without_reduction'];
            $subtotalWithReduction = $product['price_without_reduction'];
            $costNet = $product['price_with_reduction_without_tax'];
            $costTax = $product['price_with_reduction'] - $product['price_with_reduction_without_tax'];
            $cost = $product['total_wt'];
            $item = [
                'id' => (string) $product['id_product'],
                'quantity' => (int) $product['quantity'],
                'subtotal_net_cents' => Money::toCents($netSubtotal),
                'subtotal_tax_cents' => Money::toCents($subtotalWithReduction - $netSubtotal),
                'subtotal_cents' => Money::toCents($subtotalWithReduction),
                'cost_net_cents' => Money::toCents($costNet),
                'cost_tax_cents' => Money::toCents($costTax),
                'cost_cents' => Money::toCents($cost),
            ];

            if ($product['id_product_attribute']) {
                if (array_key_exists($product['id_product'] . '_' . $product['id_product_attribute'], $indexedProducts)) {
                    $item['attributes'] = $indexedProducts[$product['id_product'] . '_' . $product['id_product_attribute']]['attributes'];
                } else {
                    $extra_product = new \Product($product['id_product']);
                    $combinations = $extra_product->getAttributeCombinationsById(
                        (int) $product['id_product_attribute'], 
                        (int) ContextHelper::getLanguageId(), 
                        true
                    );
                    
                    $item['attributes'] = [];
                    foreach ($combinations as $combination) {
                        $item['attributes'][(string) $combination['id_attribute_group']] = (string) $combination['id_attribute'];
                    }
                }
            }

            $pricedProducts[] = $item;
        }

        return $pricedProducts;
    }

    /**
     * @throws \PrestaShopDatabaseException
     * @throws \PrestaShopException
     */
    protected function buildQuotes(\Cart $cart, array $products = [], array $deliveryOptions = [], $coupon = '', $couponAdded = false): array
    {
        if (empty($deliveryOptions)) {
            $discounts = $this->getCartDiscounts();

            return [[
                'items' => $products,
                'total_cents' => Money::toCents($cart->getOrderTotal(true, \Cart::BOTH)),
                'discount_cents' => $discounts['discount'],
                'fees' => $discounts['fees'],
            ]];
        }

        // if the coupon has not been added successfully and no carrier succeeds in adding it we'll raise an error
        $atLeastOneCarrierMatchedCoupon = $couponAdded;
        $quotes = [];

        foreach ($deliveryOptions as $option_id => $option) {
            $carriers = $option['carrier_list'];
            /** @var \Carrier $carrier */
            $carrier = $carriers[$id = key($carriers)]['instance'];
            $deliveryOption = [
                $cart->id_address_delivery => $option_id,
            ];
            $cart->setDeliveryOption($deliveryOption);

            $paymentOptions = self::parsePaymentOptionsFromCODModules($cart);

            // try to add the coupon again if not added to account for carrier restrictions
            if (!$couponAdded) {
                $couponAdded = CartService::addCoupon($cart, $coupon);
                $atLeastOneCarrierMatchedCoupon = $atLeastOneCarrierMatchedCoupon || $couponAdded;
            }

            $shippingOption = [
                'id' => (string) $id,
                'name' => $carrier->name . ' (' . $this->getDeliveryOptionTitle($carrier, ContextHelper::getLanguageId()) . ')',
                'net_cents' => Money::toCents($cart->getOrderTotal(false, \Cart::ONLY_SHIPPING)),
                'tax_cents' => Money::toCents($cart->getOrderTotal(true, \Cart::ONLY_SHIPPING) - $cart->getOrderTotal(false, \Cart::ONLY_SHIPPING)),
                'total_cents' => Money::toCents($cart->getOrderTotal(true, \Cart::ONLY_SHIPPING)),
            ];
            if ($type = $this->getDeliveryOptionType($carrier)) {
                $shippingOption['type'] = $type;
            }

            $discounts = $this->getCartDiscounts();

            $quotesToAdd = [
                [
                    'items' => $products,
                    'total_cents' => Money::toCents($cart->getOrderTotal(true, \Cart::BOTH)),
                    'shipping_option' => $shippingOption,
                    'discount_cents' => $discounts['discount'],
                    'fees' => $discounts['fees'],
                    'payment_methods' => [],
                ],
            ];
            \Hook::exec('actionSimplerCheckoutBuildQuote', ['quotes' => &$quotesToAdd, 'payment_options' => $paymentOptions, 'cart' => $cart]);
            array_push($quotes, ...$quotesToAdd);
        }

        if ($coupon && !$atLeastOneCarrierMatchedCoupon) {
            throw new InapplicableCouponException("could not apply coupon '$coupon' to cart");
        }

        return $quotes;
    }

    /**
     * @throws \PrestaShopDatabaseException
     * @throws \PrestaShopException
     */
    protected function getCartDiscounts()
    {
        $cart = $this->cart;
        $discounts = [];
        $fees = [];

        if (method_exists($this->context, 'getComputingPrecision')) {
            $computingPrecision = $this->context->getComputingPrecision();
            $calculator = $cart->newCalculator($cart->getProducts(), $cart->getCartRules(), $cart->id_carrier, $computingPrecision);
            $calculator->processCalculation();
            $cartRulesData = $calculator->getCartRulesData();
            foreach ($cartRulesData as $cartRuleData) {
                $cartRule = $cartRuleData->getCartRule();
                if (isset($cartRule->code) && $cartRule->code) {
                    $discountAmount = $cartRuleData->getDiscountApplied()->getTaxIncluded();
                    $discounts[] = $discountAmount;
                } else {
                    $fees[] = [
                        'title' => $cartRule->name,
                        'cost_cents' => -Money::toCents($cartRuleData->getDiscountApplied()->getTaxIncluded()),
                    ];
                }
            }
        } else {
            $cartRules = $cart->getCartRules();
            foreach ($cartRules as $cartRule) {
                if (isset($cartRule['code']) && $cartRule['code']) {
                    $discountAmount = $cartRule['value_real'];
                    $discounts[] = $discountAmount;
                } else {
                    $fees[] = [
                        'title' => $cartRule['name'],
                        'cost_cents' => -Money::toCents($cartRule['value_real']),
                    ];
                }
            }
        }

        return [
            'discount' => Money::toCents(array_sum($discounts)),
            'fees' => $fees,
        ];
    }

    protected function getDeliveryOptionTitle(\Carrier $carrier, $currentLang): string
    {
        $title = '';
        if (is_string($carrier->delay)) {
            $title = $carrier->delay;
        }

        if (is_array($carrier->delay)) {
            foreach ($carrier->delay as $landIg => $msg) {
                if ($landIg == $currentLang) {
                    $title = $msg;
                    break;
                }
            }
        }

        return $title;
    }

    protected function getDeliveryOptionType(\Carrier $carrier): string
    {
        if (stripos($carrier->name, 'box now') !== false || stripos($carrier->name, 'boxnow') !== false) {
            return 'BOX_NOW';
        }
        if ($type = $this->checkIfCarrierIsPickupPoint($carrier)) {
            return $type;
        }

        return '';
    }
}
