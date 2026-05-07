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
if (!defined('_PS_VERSION_')) {
    exit;
}

use PrestaShop\PrestaShop\Adapter\Entity\ModuleFrontController;

class SimplerCheckoutSuccessModuleFrontController extends ModuleFrontController
{
    public function initContent()
    {
        try {
            $orderId = (int) Tools::getValue('order_id');

            if (isset($this->context->cart)) {
                $this->context->cart->delete();
                $this->context->cookie->__set('id_cart', 0);
            }

            $order = new \Order($orderId);
            if (!Validate::isLoadedObject($order)) {
                Tools::redirect('index.php');
            }

            $customer = new \Customer((int) $order->id_customer);
            if (!Validate::isLoadedObject($customer)) {
                Tools::redirect('index.php');
            }

            $this->context->cookie->id_customer = $customer->id;
            $module_id = $this->module->id;
            $payment_module = Module::getInstanceByName($order->module);
            if ($payment_module) {
                $module_id = $payment_module->id;
            }
            $url = $this->context->link->getPageLink(
                'order-confirmation',
                true,
                (int) $this->context->language->id,
                [
                    'id_cart' => $order->id_cart,
                    'id_module' => $module_id,
                    'id_order' => $order->id,
                    'key' => $customer->secure_key,
                ]
            );
            Tools::redirect($url);
        } catch (\Exception $e) {
            Tools::redirect($this->context->link->getPageLink('index'));
        }
    }
}
