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
use Simpler\Checkout\Helper\OrderHelper;
use Simpler\Checkout\Simpler;

if (!defined('_PS_VERSION_')) {
    exit;
}

trait AsyncPaymentModules
{
    protected function setPendingStatusToOrder(array &$params)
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

        $orderReq = $params['order_request'];
        if (isset($orderReq['status']) && $orderReq['status'] == 'PENDING') {
            $modules_order_status = OrderHelper::getDefaultPendingStatusId();
            if ($modules_order_status) {
                $params['order_status'] = $modules_order_status;
            }
        }
    }

    protected function editableStatusesForPaymentUpdate(array &$params)
    {
        if (!array_key_exists('order', $params)) {
            return;
        }

        if (!array_key_exists('editable_statues', $params)) {
            return;
        }

        if (!array_key_exists('event_data', $params)) {
            return;
        }

    }

    protected function filterStatusForPaymentUpdate(array &$params)
    {
        if (!array_key_exists('order', $params)) {
            return;
        }

        if (!array_key_exists('order_status', $params)) {
            return;
        }

        if (!array_key_exists('event_data', $params)) {
            return;
        }

    }

}
