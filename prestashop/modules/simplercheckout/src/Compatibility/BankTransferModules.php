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
use Simpler\Checkout\Simpler;

if (!defined('_PS_VERSION_')) {
    exit;
}

trait BankTransferModules
{
    protected function setBankTransferToOrder(array &$params)
    {
        if (!array_key_exists('order_request', $params)) {
            return;
        }

        if (!array_key_exists('order', $params)) {
            return;
        }

        if (!array_key_exists('order_status', $params)) {
            return;
        }

        if (!array_key_exists('payment_options', $params)) {
            return;
        }

        $orderReq = $params['order_request'];
        $order = $params['order'];
        $allOptions = $params['payment_options'];

        if ($orderReq['payment']['type'] == 'BANK_TRANSFER') {
            $po = $allOptions['ps_wirepayment'][0];
            $order->module = $po->getModuleName();
            $order->payment = $po->getCallToActionText();
            if (\Configuration::get(Simpler::SHOW_DETAILED_PAYMENT_INFO)) {
                $order->payment = Simpler::PAYMENT_METHOD_NAME . ' (BANK_TRANSFER)';
            }
            $modules_order_status = $this->findBankTransferOrderStatusId();
            if ($modules_order_status) {
                $params['order_status'] = $modules_order_status;
            }
        }
    }

    protected function findBankTransferOrderStatusId()
    {
        $statuses = \OrderState::getOrderStates((int) ContextHelper::getLanguageId());
        foreach ($statuses as $status) {
            if ($status['module_name'] == 'ps_wirepayment') {
                return (int) $status['id_order_state'];
            }
        }

        $sql = 'SELECT id_order_state FROM ' . _DB_PREFIX_ . 'order_state WHERE template = "bankwire" LIMIT 1';
        $result = \Db::getInstance()->getValue($sql);

        if ($result) {
            return (int) $result;
        }

        return null;
    }
}
