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

namespace Simpler\Checkout\Helper;

use Simpler\Checkout\Simpler;

if (!defined('_PS_VERSION_')) {
    exit;
}


class OrderHelper
{
    public static function getOnBackorderNotPaidStatusId()
    {
        return (int) \Configuration::get('PS_OS_OUTOFSTOCK_UNPAID');
    }

    public static function getOnBackorderPaidStatusId()
    {
        return (int) \Configuration::get('PS_OS_OUTOFSTOCK');
    }    

    public static function getSimplerPendingStatusId()
    {
        $id_order_state = \Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
        SELECT os.id_order_state
        FROM `' . _DB_PREFIX_ . 'order_state` os
        WHERE os.module_name="simplercheckout"');

        if ($id_order_state > 0) {
            return (int) $id_order_state;
        }

        return null;

    }

    public static function installSimplerPendingStatus()
    {
        $orderState = new \OrderState();

        foreach (\Language::getLanguages(false) as $lang) {
            $orderState->name[(int)$lang['id_lang']] = 'Pending payment';
        }

        $orderState->module_name = 'simplercheckout';
        $orderState->color = '#4169E1';
        $orderState->paid = false;
        $orderState->logable = false;
        $orderState->shipped = false;
        $orderState->delivery = false;
        $orderState->hidden = false;

        if ($orderState->add()) {
            return (int) $orderState->id;
        }

        return null;

    }

    public static function getDefaultPendingStatusId($langId = null, $shopId = null)
    {
        return self::getSimplerPendingStatusId();
        return \Configuration::get(
            Simpler::PENDING_STATUS,
            $langId,
            null,
            $shopId,
            \Configuration::get(
                Simpler::DEFAULT_PENDING_STATUS,
                $langId,
                null,
                $shopId
            )
        );
    }

    public static function getDefaultSuccessStatusId($langId = null, $shopId = null)
    {
        return \Configuration::get(
            Simpler::ORDER_STATUS,
            $langId,
            null,
            $shopId,
            \Configuration::get(
                Simpler::DEFAULT_ORDER_STATUS,
                $langId,
                null,
                $shopId
            )
        );
    }

    public static function getDefaultErrorStatusId($langId = null, $shopId = null)
    {
        return \Configuration::get(
            Simpler::ERROR_STATUS,
            $langId,
            null,
            $shopId,
            \Configuration::get(
                Simpler::DEFAULT_ERROR_STATUS,
                $langId,
                null,
                $shopId
            )
        );
    }
}