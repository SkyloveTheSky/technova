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

use Simpler\Checkout\Compatibility\DiscountModules;
use Simpler\Checkout\Compatibility\GiftCardModules;
use Simpler\Checkout\Exception\InvalidCouponException;
use Simpler\Checkout\Exception\OutOfStockProductException;
use Simpler\Checkout\Exception\UnavailableProductException;
use Simpler\Checkout\Exception\UnshippableLocationException;
use Simpler\Checkout\Helper\ContextHelper;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class CartService
{
    use DiscountModules;
    use GiftCardModules;

    public static function createCart($context, $currency, $shopId, $customerId): \Cart
    {
        $shop = new \Shop((int) $shopId);

        $cart = new \Cart();
        $currency = self::getCurrency($currency, $shopId);
        $cart->id_currency = $currency->id;
        $cart->id_lang = $context->language->id;
        $cart->id_shop = $shop->id;
        $cart->id_shop_group = $shop->id_shop_group;
        $cart->id_customer = $customerId;
        $added = $cart->add();
        if (!$added) {
            throw new \Exception('could not initialize empty cart');
        }

        return $cart;
    }

    /**
     * @throws OutOfStockProductException
     * @throws UnavailableProductException
     */
    public static function addProducts(\Cart $cart, array $products)
    {
        foreach ($products as $product) {
            $combinationId = null;
            $attrs = $product['attributes'] ?? null;
            if (is_array($attrs) && !empty($attrs)) {
                self::cleanCustomizationAttributes($attrs);
                self::callGiftCardModulesCleanProductAttributes($attrs);
                $attributeIds = [];
                foreach ($attrs as $attributeId) {
                    $attributeIds[] = $attributeId;
                }
                if (!empty($attrs)) {
                    $combinationId = \Product::getIdProductAttributeByIdAttributes($product['id'], $attributeIds, true);
                }
            }
            $availableQuantity = self::getStock($product['id'], $combinationId);
            $requestedQuantity = $product['quantity'];
            if ($availableQuantity < $requestedQuantity && $availableQuantity != -1) {
                throw new OutOfStockProductException("product '{$product['id']}' is out of stock");
            }

            $customizationId = self::addCustomizationToProduct($cart, $product);

            $addedElsewhere = false;
            // adds only gift cards
            $addedElsewhere |= self::callGiftCardModulesBeforeAddToCart($cart, $product, $combinationId, $customizationId);
            // adds all products if QuantityDiscount module exists
            if (!$addedElsewhere) {
                $addedElsewhere |= self::callDiscountModulesBeforeAddToCart($cart, $product, $combinationId, $customizationId);
            }
            // normal add to card
            if (!$addedElsewhere) {
                $added = $cart->updateQty($product['quantity'], $product['id'], $combinationId, $customizationId);
                if ($added === false) {
                    throw new UnavailableProductException("product '{$product['id']}' could not be added to cart");
                }
            }
        }
    }

    public static function getStock($productId, $combinationId = null, $shopId = null): int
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
     * @throws InvalidCouponException
     */
    public static function addCoupon(\Cart $cart, $couponCode)
    {
        if (!$couponCode) {
            return true;
        }
        $context = ContextHelper::getLegacyContext();

        $codes = explode(',', $couponCode);
        foreach ($codes as $idx => $cc) {
            $id = \CartRule::getIdByCode(trim($cc));
            if (!$id) {
                throw new InvalidCouponException("coupon '$cc' does not exist");
            }
            \CartRule::resetStaticCache();
            $cartRule = new \CartRule($id);
            if (!\Validate::isLoadedObject($cartRule)) {
                throw new InvalidCouponException("coupon '$cc' could not be loaded");
            }

            $cart->removeCartRule($cartRule->id);

            // if the coupon belongs to a module, the module should add the coupon to the cart
            $addedElsewhere = self::callDiscountModulesBeforeAddCoupon($cart, $cartRule, $context);
            if ($addedElsewhere) {
                continue;
            }

            $error = $cartRule->checkValidity($context);
            if ($error) {
                return false;
            }

            $cart->addCartRule($cartRule->id);
        }

        return true;
    }

    /**
     * @throws UnshippableLocationException
     */
    public static function getCountry($countryIsoCode, $shopId): \Country
    {
        $countryId = \Country::getByIso($countryIsoCode);
        $country = new \Country((int) $countryId, null, (int) $shopId);

        if (!\Validate::isLoadedObject($country) || !$country->active) {
            throw new UnshippableLocationException("country '$countryIsoCode' is not supported");
        }

        return $country;
    }

    public static function getCurrency($code, $shopId): \Currency
    {
        $id = \Currency::getIdByIsoCode($code, $shopId);
        if ($id === 0) {
            throw new BadRequestHttpException("currency '$code' doesn't exist");
        }

        return new \Currency($id);
    }

    public static function createAddress($firstName, $lastName, $streetAddress, $postcode, $state, $city, \Country $country, $phone, $customerId, $dni, $notes = null): \Address
    {
        $stateId = 0;
        if ($country->contains_states) {
            $stateId = self::getStateId($state, $country->id);
        }

        $required_fields = \AddressFormat::getFieldsRequired();

        $address = new \Address();
        $address->alias = 'Simpler Checkout';
        $address->id_customer = $customerId;
        $address->firstname = $firstName;
        $address->lastname = $lastName;
        $address->address1 = $streetAddress;
        if (in_array('address2', $required_fields)) {
            $address->address2 = $streetAddress;
        }
        $address->postcode = $postcode;
        $address->city = $city;
        $address->id_country = $country->id;
        $address->phone = $phone;
        if (in_array('phone_mobile', $required_fields)) {
            $address->phone_mobile = $phone;
        }
        $address->id_state = $stateId;
        if (\Country::isNeedDniByCountryId($country->id)) {
            $address->dni = $dni;
        }

        if ($notes !== null) {
            $address->other = $notes;
        }

        $address->validateFields();

        $existingAddressId = self::existingAddress($address);
        if ($existingAddressId !== 0) {
            return new \Address($existingAddressId);
        }

        $address->add();

        return new \Address($address->id);
    }

    public static function addAddress(\Cart $cart, \Address $address)
    {
        foreach ($cart->getProducts() as $product) {
            $cart->setProductAddressDelivery(
                $product['id_product'],
                $product['id_product_attribute'],
                $product['id_address_delivery'] ?? 0,
                $address->id
            );
        }
        $cart->id_address_delivery = $address->id;
        $cart->id_address_invoice = $address->id;
    }

    protected static function getStateId($state, $id_country): int
    {
        $query = new \DbQuery();
        $query->select('id_state');
        $query->from('state');
        $query->where("id_country = '" . pSQL($id_country) . "'");
        $query->where("iso_code = '" . pSQL($state) . "'");

        return (int) \Db::getInstance()->getValue($query);
    }

    protected static function existingAddress(\Address $address): int
    {
        $query = new \DbQuery();
        $query->select('id_address');
        $query->from('address');
        $query->where("alias = '" . pSQL($address->alias) . "'");
        $query->where('id_customer = ' . (int) $address->id_customer);
        $query->where("firstname = '" . pSQL($address->firstname) . "'");
        $query->where("lastname = '" . pSQL($address->lastname) . "'");
        $query->where("address1 = '" . pSQL($address->address1) . "'");
        $query->where("address2 = '" . pSQL($address->address2) . "'");
        $query->where('postcode = ' . (int) $address->postcode);
        $query->where("city = '" . pSQL($address->city) . "'");
        $query->where("phone = '" . pSQL($address->phone) . "'");
        $query->where('id_country = ' . (int) $address->id_country);
        $query->where('id_customer = ' . (int) $address->id_customer);
        $query->where('id_state = ' . (int) $address->id_state);
        $query->where('deleted = 0');

        return (int) \Db::getInstance()->getValue($query);
    }

    public static function getOrderedCustomizationsInProduct($id_cart, $id_product)
    {
        if (
            !$result = \Db::getInstance()->executeS(
                'SELECT `id_customization`, `quantity`,`id_product`
            FROM `' . _DB_PREFIX_ . 'customization`
            WHERE `id_product`=' . (int) $id_product . ' AND `id_cart` = ' . (int) $id_cart
            )
        ) {
            return false;
        }
        $customizations = [];
        foreach ($result as $row) {
            $customizations[(int) $row['id_customization']] = $row;
        }

        return $customizations;
    }

    public static function cleanCustomizationAttributes(&$attrs)
    {
        if (is_array($attrs) && !empty($attrs)) {
            foreach ($attrs as $key => $value) {
                if (strpos($key, 'customization_') === 0) {
                    unset($attrs[$key]);
                }
            }
        }
    }

    public static function getCustomizationAttributes($attrs)
    {
        $gc_attrs = [];
        if (is_array($attrs) && !empty($attrs)) {
            foreach ($attrs as $key => $value) {
                if (strpos($key, 'customization_') === 0) {
                    $field_id = str_replace('customization_', '', $key);
                    $gc_attrs[$field_id] = $value;
                }
            }
        }

        return $gc_attrs;
    }

    public static function addCustomizationToProduct($cart, $product)
    {
        $attrs = $product['attributes'] ?? null;
        $gc_attrs = self::getCustomizationAttributes($attrs);
        if (empty($gc_attrs)) {
            return false;
        }

        foreach ($gc_attrs as $field_id => $value) {
            $cart->addTextFieldToProduct(
                $product['id'],
                $field_id,
                \Product::CUSTOMIZE_TEXTFIELD,
                $value
            );
        }

        $customizations = $cart->getProductCustomization(
            $product['id'],
            null,
            true
        );

        if (!empty($customizations) && isset($customizations[0]['id_customization'])) {
            $id_customization = (int) $customizations[0]['id_customization'];

            return $id_customization;
        }

        return false;
    }
}
