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

use Simpler\Checkout\Compatibility\GiftCardModules;
use Simpler\Checkout\Helper\ContextHelper;
use Simpler\Checkout\Service\CartService;
use Simpler\Checkout\Service\OpenSSLEncrypt;
use Simpler\Checkout\Simpler;

abstract class ButtonPresenter
{
    use GiftCardModules;

    /** @var \Context */
    protected $context;

    /**
     * @param \Context $context
     */
    protected function __construct(\Context $context)
    {
        $this->context = $context;
    }

    abstract protected function getProducts();

    abstract protected function getCoupon();

    public function getSerializedPayload()
    {
        return \Tools::htmlentitiesUTF8(base64_encode(json_encode($this->getPayload())));
    }

    public function getPayload()
    {
        $payload = [
            'cart' => $this->mapProducts(),
            'coupon' => $this->getCoupon(),
            'currency' => $this->context->currency->iso_code,
            'session' => $this->getSessionId(),
        ];
        if (!empty($metadata = $this->getMetaData())) {
            $payload['metadata'] = $metadata;
        }

        return $payload;
    }

    private function mapProducts()
    {
        $mapped = [];
        foreach ($this->getProducts() as $product) {
            if (isset($product['id_product_attribute']) && $product['id_product_attribute'] > 0) {
                $attrs = $this->mapProductAttributes($product);
            } else {
                $attrs = new \stdClass();
            }
            $this->callGiftCardModulesBeforeAddToPayload($attrs, $product['id_product'], $product['id_product_attribute'] ?? 0, $this->context->cart);

            $this->convertOrderedCustomizationsToAttrs($attrs, $product);

            $mapped[] = [
                'product_id' => $product['id_product'],
                'quantity' => $product['cart_quantity'] ?? 1,
                'attributes' => $attrs,
                'purchasable' => $product['quantity_available'] > 0 || $product['allow_oosp'] > 0,
            ];
        }

        return $mapped;
    }

    public function shouldRender()
    {
        $config = (string) \Configuration::get(Simpler::EXCLUDED_PRODUCT_CATEGORIES);
        if ($config === '') {
            return true;
        }

        $excluded_product_categories = array_filter(explode(';', $config), function ($v) {
            return $v !== '';
        });

        if (empty($excluded_product_categories)) {
            return true;
        }

        foreach ($this->getProducts() as $product) {
            $product = new \Product($product['id_product']);
            foreach ($product->getCategories() as $category_id) {
                if (in_array($category_id, $excluded_product_categories)) {
                    return false;
                }
            }
        }

        return true;
    }

    private function mapProductAttributes($product)
    {
        $attrs = \Product::getAttributesParams($product['id_product'], $product['id_product_attribute']);
        $ret = [];
        foreach ($attrs as $a) {
            $ret[(string) $a['id_attribute_group']] = (string) $a['id_attribute'];
        }

        return $ret;
    }

    private function getSessionId()
    {
        $cid = ContextHelper::getCustomerId();
        $secret = \Configuration::get(Simpler::APP_PASSWORD_KEY);

        if (!strlen($secret) || !strlen($cid)) {
            return null;
        }

        return OpenSSLEncrypt::encrypt($cid, $secret);
    }

    private function getMetaData()
    {
        $metadata = [];
        $hookData = \Hook::exec('actionSimplerCheckoutAddExtraDataToPayload', [
            'metadata' => &$metadata,
        ]);

        return $metadata;
    }

    private function convertOrderedCustomizationsToAttrs(&$attrs, $product)
    {
        $customization = null;
        
        if (isset($product['id_customization']) && $product['id_customization'] > 0) {
            $customization = new \Customization($product['id_customization']);
        }else{
            $context = ContextHelper::getLegacyContext();
            $cart = $context->cart;
            $cs = CartService::getOrderedCustomizationsInProduct($cart->id, $product['id_product']);
            $customization = !empty($cs) ? new \Customization(end($cs)['id_customization']) : null;
        }

        if ($customization !== null) {
            $texts = $customization->getWsCustomizedDataTextFields();
            foreach ($texts as $t) {
                if (is_array($attrs)) {
                    $attrs['customization_' . $t['id_customization_field']] = $t['value'];
                } else {
                    $attrs->{'customization_' . $t['id_customization_field']} = $t['value'];
                }
            }
        }
    }
}
