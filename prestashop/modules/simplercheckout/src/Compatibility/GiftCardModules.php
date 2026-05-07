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

trait GiftCardModules
{
    public static function callGiftCardModulesBeforeAddToPayload(&$attrs, $productId, $combinationId, $cart)
    {
        CompatGiftCard::setPayloadAttributes($attrs, $productId, $combinationId, $cart);
    }

    public static function callGiftCardModulesCleanProductAttributes(&$attrs)
    {
        CompatGiftCard::cleanProductAttributes($attrs);
    }

    public static function callGiftCardModulesBeforeAddToCart($cart, $product, $combinationId, $customizationId)
    {
        $added = false;
        $added |= CompatGiftCard::addToCart($cart, $product, $combinationId, $customizationId);

        return $added;
    }
}

// Timactive - Gift Card
// https://addons.prestashop.com/en/wishlist-gift-card/16680-gift-card-advanced-solution.html
class CompatGiftCard
{
    public static function setPayloadAttributes(&$attrs, $productId, $combinationId, $cart)
    {
        if (!\Module::isEnabled('giftcard')) {
            return;
        }

        $giftCard = \Module::getInstanceByName('giftcard');
        if (!$giftCard || !is_object($giftCard) || !method_exists($giftCard, 'isGiftCard') || !$giftCard->isGiftCard($productId)) {
            return;
        }

        $giftCardProduct = new \GiftCardProduct($productId);
        $customizations = \GiftCard::getOrderedCustomizationsInProduct($cart->id, $productId);

        $from = '';
        $template_id = '';
        $mail_to = '';
        $to = '';
        $message = '';
        $delivery_date = '';

        foreach ($customizations as $customization) {
            $from = \GiftCard::getCustDataValue($customization['id_customization'], $giftCardProduct->id_customization_field_from);
            $template_id = \GiftCard::getCustDataValue($customization['id_customization'], $giftCardProduct->id_customization_field_template);
            $mail_to = \GiftCard::getCustDataValue($customization['id_customization'], $giftCardProduct->id_customization_field_mailto);
            $to = \GiftCard::getCustDataValue($customization['id_customization'], $giftCardProduct->id_customization_field_lastname);
            $message = \GiftCard::getCustDataValue($customization['id_customization'], $giftCardProduct->id_customization_field_message);
            $delivery_date = \GiftCard::getCustDataValue($customization['id_customization'], $giftCardProduct->id_customization_field_deliverydate);
        }

        $extra_attrs = [];
        if ($template_id && $from && $to && $message) {
            $extra_attrs['giftcard_template_id'] = $template_id;
            $extra_attrs['giftcard_from'] = $from;
            $extra_attrs['giftcard_mail_to'] = $mail_to;
            $extra_attrs['giftcard_to'] = $to;
            $extra_attrs['giftcard_message'] = $message;
            $extra_attrs['giftcard_delivery_date'] = $delivery_date;
        }

        if (!empty($extra_attrs)) {
            if (is_array($attrs)) {
                $attrs = array_merge($attrs, $extra_attrs);
            } else {
                $attrs = $extra_attrs;
            }
        }
    }

    public static function cleanProductAttributes(&$attrs)
    {
        if (!\Module::isEnabled('giftcard')) {
            return;
        }

        if (is_array($attrs) && !empty($attrs)) {
            foreach ($attrs as $key => $value) {
                if (strpos($key, 'giftcard_') === 0) {
                    unset($attrs[$key]);
                }
            }
        }
    }

    public static function getGiftCardAttributes($attrs)
    {
        $gc_attrs = [];
        if (is_array($attrs) && !empty($attrs)) {
            foreach ($attrs as $key => $value) {
                if (strpos($key, 'giftcard_') === 0) {
                    $gc_attrs[$key] = $value;
                }
            }
        }

        return $gc_attrs;
    }

    public static function addToCart($cart, $product, $combinationId, $customizationId = false)
    {
        if (!\Module::isEnabled('giftcard')) {
            return false;
        }

        $giftCard = \Module::getInstanceByName('giftcard');

        if (!$giftCard || !is_object($giftCard) || !method_exists($giftCard, 'isGiftCard') || !$giftCard->isGiftCard($product['id'])) {
            return false;
        }

        $gc_attrs = self::getGiftCardAttributes($product['attributes'] ?? []);
        $_POST['ajax'] = 1;
        $_POST['receptmode'] = $gc_attrs['giftcard_mail_to'] ? 1 : 0;
        $_POST['mailto'] = $gc_attrs['giftcard_mail_to'];
        $_POST['days'] = $gc_attrs['giftcard_delivery_date'] ? date('d', strtotime($gc_attrs['giftcard_delivery_date'])) : '';
        $_POST['months'] = $gc_attrs['giftcard_delivery_date'] ? date('m', strtotime($gc_attrs['giftcard_delivery_date'])) : '';
        $_POST['years'] = $gc_attrs['giftcard_delivery_date'] ? date('Y', strtotime($gc_attrs['giftcard_delivery_date'])) : '';
        $_POST['action'] = 'addgiftcard';
        $_POST['id_lang'] = '1';
        $_POST['token'] = \Tools::getToken();
        $_POST['id_gift_card_template'] = $gc_attrs['giftcard_template_id'];
        $_POST['id_product_virtual'] = $product['id'];
        $_POST['from'] = $gc_attrs['giftcard_from'];
        $_POST['lastname'] = $gc_attrs['giftcard_to'];
        $_POST['message'] = $gc_attrs['giftcard_message'];
        $_POST['rand'] = time();

        $errors = [];
        $receptmode = (int) \Tools::getValue('receptmode', 0);
        $id_product = (int) \Tools::getValue('id_product_virtual');
        ContextHelper::setCookie('id_cart', (int) $cart->id);
        $card = new \GiftCardProduct($id_product);

        $mailto = \Tools::getValue('mailto', '');
        $lastname = \Tools::getValue('lastname', '');
        $from = \Tools::getValue('from', '');
        $message = trim(\Tools::getValue('message', ''));
        $template_id = (int) \Tools::getValue('id_gift_card_template', 0);
        $delivery_date = (\Tools::getValue('years', '') == ''
            ? ''
            : (int) \Tools::getValue('years') . '-'
                . (int) \Tools::getValue('months') . '-'
                . (int) \Tools::getValue('days'));
        $gift_card_template = new \GiftCardTemplate($template_id);

        $id_cfield_mailto = (int) $card->id_customization_field_mailto;
        $id_cfield_message = (int) $card->id_customization_field_message;
        $id_cfield_from = (int) $card->id_customization_field_from;
        $id_cfield_lastname = (int) $card->id_customization_field_lastname;
        $id_cfield_deliverydate = (int) $card->id_customization_field_deliverydate;
        $id_cfield_template = (int) $card->id_customization_field_template;
        $id_cfield_image = (int) $card->id_customization_field_image;

        $file_name = bin2hex(random_bytes(16));
        $product_picture_width = (int) \Configuration::get('PS_PRODUCT_PICTURE_WIDTH');
        $product_picture_height = (int) \Configuration::get('PS_PRODUCT_PICTURE_HEIGHT');
        if ($gift_card_template->issvg) {
            $svgparams = [];
            $svgparams['price'] = round($card->amount);
            $svgparams['from'] = $from;
            $svgparams['lastname'] = $lastname;
            $svgparams['message'] = $message;
            $svgparams['mailto'] = $mailto;
            $svg = \GiftCardTools::buildTemplateSvgV2(
                $gift_card_template,
                $svgparams,
                ContextHelper::getLanguageId()
            );
            if (!\GiftCardTools::resizeImageWithTemplate(
                $svg,
                _PS_UPLOAD_DIR_ . $file_name,
                0,
                1600,
                920,
                'jpg'
            )) {
                $errors[] = 'An error occurred while creating template';
            } elseif (!\GiftCardTools::resizeImageWithTemplate(
                $svg,
                _PS_UPLOAD_DIR_ . $file_name . '_small',
                0,
                $product_picture_width,
                $product_picture_height,
                'jpg'
            )) {
                $errors[] = 'An error occurred while creating template';
            } elseif (!chmod(_PS_UPLOAD_DIR_ . $file_name, 0777)
                    || !chmod(_PS_UPLOAD_DIR_ . $file_name . '_small', 0777)) {
                $errors[] = 'An error occurred while creating template.';
            } else {
                $cart->addPictureToProduct(
                    $card->id,
                    $id_cfield_image,
                    \Product::CUSTOMIZE_FILE,
                    $file_name
                );
            }
        } else {
            $template_path = $gift_card_template->img_dir . $gift_card_template->id . '/';
            if (!\GiftCardTools::imageResize(
                $template_path . $gift_card_template->id . '.jpg',
                _PS_UPLOAD_DIR_ . $file_name
            )) {
                $errors[] = 'An error occurred while copying image';
            } elseif (!\GiftCardTools::imageResize(
                $template_path . $gift_card_template->id . '.jpg',
                _PS_UPLOAD_DIR_ . $file_name . '_small',
                $product_picture_width,
                $product_picture_height
            )) {
                $errors[] = 'An error occurred while copying image';
            } elseif (!chmod(_PS_UPLOAD_DIR_ . $file_name, 0777)
                    || !chmod(_PS_UPLOAD_DIR_ . $file_name . '_small', 0777)) {
                $errors[] = 'An error occurred while creating template.';
            } else {
                $cart->addPictureToProduct(
                    $card->id,
                    $id_cfield_image,
                    \Product::CUSTOMIZE_FILE,
                    $file_name
                );
            }
        }
        $cart->addTextFieldToProduct(
            $card->id,
            $id_cfield_from,
            \Product::CUSTOMIZE_TEXTFIELD,
            $from
        );
        $cart->addTextFieldToProduct(
            $card->id,
            $id_cfield_lastname,
            \Product::CUSTOMIZE_TEXTFIELD,
            $lastname
        );
        $cart->addTextFieldToProduct(
            $card->id,
            $id_cfield_message,
            \Product::CUSTOMIZE_TEXTFIELD,
            $message
        );
        $cart->addTextFieldToProduct(
            $card->id,
            $id_cfield_template,
            \Product::CUSTOMIZE_TEXTFIELD,
            $template_id
        );
        $cart->addTextFieldToProduct(
            $card->id,
            $id_cfield_mailto,
            \Product::CUSTOMIZE_TEXTFIELD,
            $mailto
        );
        $cart->addTextFieldToProduct(
            $card->id,
            $id_cfield_deliverydate,
            \Product::CUSTOMIZE_TEXTFIELD,
            $delivery_date
        );
        $customization_datas = $cart->getProductCustomization(
            $card->id,
            null,
            true
        );

        $id_customization = 0;
        if (!empty($customization_datas) && isset($customization_datas[0]) && (int) $customization_datas[0]['id_customization']) {
            $id_customization = (int) $customization_datas[0]['id_customization'];
            $update_quantity = $cart->updateQty(
                1,
                $card->id,
                $combinationId,
                $id_customization
            );

            return $update_quantity;
        }

        return false;
    }
}
