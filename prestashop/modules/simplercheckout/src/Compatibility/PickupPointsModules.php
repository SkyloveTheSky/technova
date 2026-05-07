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

if (!defined('_PS_VERSION_')) {
    exit;
}

trait PickupPointsModules
{
    protected function checkIfCarrierIsPickupPoint($carrier)
    {
        // TODO strategy pattern when more appear
        if (CompatGLSShipping::checkIfCarrierIsGLSPickupPoint($carrier)) {
            return "GLS_PICKUP_POINT";
        } elseif (CompatSLMShipping::checkIfCarrierIsSLMPoint($carrier)) {
            return "SKROUTZ_PICKUP_POINT";
        };

        return false;
    }

    protected function savePickupPointToOrder($pickupPoint, $cart, $order = null)
    {
        if ($pickupPoint['type'] == "GLS_PICKUP_POINT") {
            CompatGLSShipping::saveGLSPickupPointToOrder($pickupPoint, $cart);
        } else if ($pickupPoint['type'] == "SKROUTZ_PICKUP_POINT") {
            CompatSLMShipping::saveSLMPoint($pickupPoint);
        }
    }
}

class CompatGLSShipping
{
    public static function checkIfCarrierIsGLSPickupPoint($carrier)
    {
        if (class_exists('Glsshipping') && \Module::isEnabled('glsshipping')) {
            $Glsshipping = new \Glsshipping();
            return $Glsshipping->isCarrierGLSParcel($carrier->id);
        }

        return false;
    }

    public static function saveGLSPickupPointToOrder($pickupPoint, $cart)
    {
        if (class_exists('Glsshipping') && \Module::isEnabled('glsshipping')) {
            if (isset($pickupPoint['type']) && $pickupPoint['type'] == 'GLS_PICKUP_POINT') {
                \Db::getInstance()->insert('gls_parcels', [
                    'id_cart' => pSQL($cart->id),
                    'codigo' => pSQL($pickupPoint['id']),
                    'nombre' => pSQL($pickupPoint['name']),
                    'direccion' => pSQL($pickupPoint['address']),
                    'cp' => pSQL($pickupPoint['postcode']),
                    'localidad' => pSQL($pickupPoint['city']),
                ]);
            }
        }
    }
}

class CompatSLMShipping
{
    public static function checkIfCarrierIsSLMPoint($carrier)
    {
        $module = \Module::getInstanceByName('slmshipping');
        if (!$module || !$module->active) {
            return false;
        }

        $config = \Configuration::get("slmshipping");
        if (!$config) {
            return false;
        }

        $settings = unserialize(base64_decode($config));
        return $settings && $settings['carrier_id'] == $carrier->id;
    }

    public static function saveSLMPoint($pickupPoint)
    {
        $module = \Module::getInstanceByName('slmshipping');
        if (!$module || !$module->active) {
            return;
        }

        $_POST['skroutz_point_id'] = $pickupPoint['id'];
        $_POST['skroutz_point_name'] = $pickupPoint['name'];
        $_POST['skroutz_point_street_name'] = $pickupPoint['address'];
        $_POST['skroutz_point_zip'] = $pickupPoint['postcode'];
        $_POST['skroutz_point_city'] = $pickupPoint['city'];

        $module->hookActionCarrierProcess([]);
    }
}
