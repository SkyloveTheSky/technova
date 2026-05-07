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
use PrestaShop\PrestaShop\Adapter\Entity\Order;
use PrestaShop\PrestaShop\Adapter\Entity\OrderHistory;
use Simpler\Checkout\Simpler;
use Simpler\Checkout\Helper\OrderHelper;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class WebhookService
{
    /**
     * @var \Context
     */
    private $context;

    public function __construct(\Context $context)
    {
        $this->context = $context;
    }

    /**
     * @return bool
     *
     * @throws \PrestaShopDatabaseException
     */
    public function execute($request): bool
    {
        $type = $request->get('type');
        $data = $request->get('data');

        if ($type == 'ORDER_UPDATED') {
            $payment_status = $data['status'];
            $order_id = (int) $data['order_id'];

            $order = new Order($order_id);
            if (!\Validate::isLoadedObject($order)) {
                throw new BadRequestHttpException('Invalid order');
            }

            $langId = (int) $order->id_lang;
            $shopId = (int) $order->id_shop;

            $current_status = (int) $order->current_state;
            $pending_status = (int) OrderHelper::getDefaultPendingStatusId($langId, $shopId);
            $backorder_unpaid_status = (int) OrderHelper::getOnBackorderNotPaidStatusId();

            $editable_statues = [$pending_status, $backorder_unpaid_status];
            \Hook::exec('actionSimplerCheckoutEditableStatusesOnAsyncPaymentUpdate', ['order' => &$order, 'editable_statues' => &$editable_statues, 'event_data' => $data]);

            if (!in_array($current_status, $editable_statues)) {
                return true;
            }

            if ($payment_status == 'PAYMENT_SUCCESS') {
                $new_order_status = (int) OrderHelper::getDefaultSuccessStatusId($langId, $shopId);

                // if backorder change status to On BackOrder (Paid)
                if ($current_status == $backorder_unpaid_status) {
                    $new_order_status = (int) OrderHelper::getOnBackorderPaidStatusId();
                }

            } elseif ($payment_status == 'PAYMENT_FAILED') {
                $new_order_status = (int) OrderHelper::getDefaultErrorStatusId($langId, $shopId);

            } else {
                throw new BadRequestHttpException('Invalid status');
            }

            \Hook::exec('actionSimplerCheckoutOrderStatusOnAsyncPaymentUpdate', ['order' => &$order, 'order_status' => &$new_order_status, 'event_data' => $data]);

            $history = new OrderHistory();
            $history->id_order = (int) $order->id;
            $history->changeIdOrderState($new_order_status, $order);
            $history->addWithemail(true);

            return true;
        }

        throw new BadRequestHttpException('Unknown type');
    }
}
