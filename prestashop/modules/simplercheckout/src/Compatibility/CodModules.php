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
use Simpler\Checkout\Service\Money;
use Simpler\Checkout\Simpler;

if (!defined('_PS_VERSION_')) {
    exit;
}

trait CodModules
{
    public static function parsePaymentOptionsFromCODModules($cart)
    {
        $paymentOptions = [];
        $codModules = ['codfee', 'ps_cashondelivery', 'ets_payment_with_fee', 'kbcodwithfee', 'cashondeliveryplus'];
        foreach ($codModules as $moduleName) {
            if (\Module::isEnabled($moduleName)) {
                $module = \Module::getInstanceByName($moduleName);
                if ($moduleName == 'kbcodwithfee') {
                    ContextHelper::smartyAssign('link', ContextHelper::getLink());
                }
                $paymentOptions = array_merge($paymentOptions, \Hook::exec('paymentOptions', ['cart' => $cart], $module->id, true));
            }
        }
        foreach ($paymentOptions as $moduleName => $paymentOption) {
            if (!is_array($paymentOption) || !count($paymentOption)) {
                unset($paymentOptions[$moduleName]);
            }
        }

        return $paymentOptions;
    }

    public static function parsePaymentInputValueByName(array $inputs, string $target_name)
    {
        foreach ($inputs as $input) {
            if ($input['name'] === $target_name) {
                return $input['value'];
            }
        }

        return null;
    }

    protected function addCodPaymentMethodToQuote(array &$params)
    {
        if (!array_key_exists('quotes', $params)) {
            return;
        }

        if (!array_key_exists('payment_options', $params)) {
            return;
        }

        if (!array_key_exists('cart', $params)) {
            return;
        }

        $options = $params['payment_options'];
        if (array_key_exists('codfee', $options)) {
            $paymentOption = $options['codfee'][0];
            $codPaymentOption = [];
            $codPaymentOption['id'] = 'codfee';
            $codPaymentOption['name'] = $paymentOption->getCallToActionText();
            $codPaymentOption['type'] = 'COD';
            $codPaymentOption['net_cents'] = null;
            $codPaymentOption['tax_cents'] = null;
            $codPaymentOption['total_cents'] = 0;
            if (class_exists('CodFee') && class_exists('CodfeeConfiguration')) {
                $codfee_id = self::parsePaymentInputValueByName($paymentOption->getInputs(), 'codfee_id');
                $conf = new \CodfeeConfiguration($codfee_id);
                $codfee = new \CodFee();
                $fee = $codfee->getFeeCost($params['cart'], (array) $conf, true);
                $codPaymentOption['net_cents'] = null;
                $codPaymentOption['tax_cents'] = null;
                $codPaymentOption['total_cents'] = Money::toCents($fee);
                $params['quotes'][0]['payment_methods'][] = $codPaymentOption;
            }
        } elseif (array_key_exists('kbcodwithfee', $options)) {
            $paymentOption = $options['kbcodwithfee'][0];
            $codPaymentOption = [];
            $codPaymentOption['id'] = 'kbcodwithfee';
            $codPaymentOption['name'] = $paymentOption->getCallToActionText();
            $codPaymentOption['type'] = 'COD';
            $codPaymentOption['net_cents'] = null;
            $codPaymentOption['tax_cents'] = null;
            $codPaymentOption['total_cents'] = Money::toCents(ContextHelper::getCookie('cod_fee',0));
            $params['quotes'][0]['payment_methods'][] = $codPaymentOption;
        } elseif (array_key_exists('cashondeliveryplus', $options)) {
            $paymentOption = $options['cashondeliveryplus'][0];
            $codPaymentOption = [];
            $codPaymentOption['id'] = 'cashondeliveryplus';
            $codPaymentOption['name'] = $paymentOption->getCallToActionText();
            $codPaymentOption['type'] = 'COD';
            $codPaymentOption['net_cents'] = null;
            $codPaymentOption['tax_cents'] = null;
            $config = \Configuration::getMultiple(['COD_FEE', 'COD_FEEFREE']);
            $fee = $config['COD_FEE'];
            $feefree = $config['COD_FEEFREE'];
            if ($fee > 0) {
                if ($feefree > 0 && $feefree > $params['cart']->getOrderTotal()) {
                    $fee = 0;
                }
            }
            $codPaymentOption['total_cents'] = $fee > 0 ? Money::toCents($fee) : 0;
            $params['quotes'][0]['payment_methods'][] = $codPaymentOption;
        } elseif (array_key_exists('ps_cashondelivery', $options)) {
            $paymentOption = $options['ps_cashondelivery'][0];
            $codPaymentOption = [];
            $codPaymentOption['id'] = 'ps_cashondelivery';
            $codPaymentOption['name'] = $paymentOption->getCallToActionText();
            $codPaymentOption['type'] = 'COD';
            $codPaymentOption['net_cents'] = null;
            $codPaymentOption['tax_cents'] = null;
            $codPaymentOption['total_cents'] = 0;
            if (class_exists('Ets_payment_with_fee')) {
                $orderTotal = Money::fromCents($params['quotes'][0]['total_cents']);
                $EtsPaymentWithFee = new \Ets_payment_with_fee();
                $fee = Money::toCents($EtsPaymentWithFee->getFeePaymentModule('ps_cashondelivery', $orderTotal));
                $codPaymentOption['net_cents'] = null;
                $codPaymentOption['tax_cents'] = null;
                $codPaymentOption['total_cents'] = $fee;
            }
            $params['quotes'][0]['payment_methods'][] = $codPaymentOption;
        } elseif (array_key_exists('ets_payment_with_fee', $options)) {
            $paymentOption = null;
            foreach ($options['ets_payment_with_fee'] as $po) {
                if (
                    strpos(strtolower($po->getCallToActionText()), 'cod') !== false
                    || strpos(strtolower($po->getCallToActionText()), 'cash') !== false
                    || strpos(strtolower($po->getCallToActionText()), 'αντικα') !== false
                ) {
                    $paymentOption = $po;
                    break;
                }
            }
            if (!$paymentOption) {
                $paymentOption = $options['ets_payment_with_fee'][0];
            }
            $paymentMethodId = array_reduce($paymentOption->getInputs(), function ($carry, $input) {
                return $input['name'] === 'id_payment_method' ? $input['value'] : $carry;
            }, 0);

            if (class_exists('Ets_payment_with_fee')) {
                $EtsPaymentWithFee = new \Ets_payment_with_fee();
                $orderTotal = Money::fromCents($params['quotes'][0]['total_cents']);
                $codPaymentOption = [];
                $codPaymentOption['id'] = 'ets_payment_with_fee/' . $paymentMethodId;
                $codPaymentOption['name'] = $paymentOption->getCallToActionText();
                $codPaymentOption['type'] = 'COD';
                $codPaymentOption['net_cents'] = null;
                $codPaymentOption['tax_cents'] = null;
                $codPaymentOption['total_cents'] = Money::toCents($EtsPaymentWithFee->getFeePayment($paymentMethodId, $orderTotal));
                $params['quotes'][0]['payment_methods'][] = $codPaymentOption;
            }
        }
    }

    protected function setCodToOrder(array &$params)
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
        if ($orderReq['payment']['id'] == 'codfee') {
            if (array_key_exists('codfee', $allOptions) && class_exists('CodfeeConfiguration')) {
                $po = $allOptions['codfee'][0];
                $codfee_id = self::parsePaymentInputValueByName($po->getInputs(), 'codfee_id');
                $codfee_text = self::parsePaymentInputValueByName($po->getInputs(), 'codfee_text_' . $codfee_id);
                if (\Configuration::get(Simpler::SHOW_DETAILED_PAYMENT_INFO)) {
                    $codfee_text = Simpler::PAYMENT_METHOD_NAME . ' (COD)';
                }
                $conf = new \CodfeeConfiguration($codfee_id);
                $order->module = $po->getModuleName();
                $order->payment = $codfee_text;
                $modules_order_status = $conf->initial_status ?? $this->findCashOnDeliveryOrderStatusId();
                if ($modules_order_status) {
                    $params['order_status'] = $modules_order_status;
                }
                $this->context->controller->controller_type = 'test';
            }
        } elseif ($orderReq['payment']['id'] == 'kbcodwithfee') {
            if (array_key_exists('kbcodwithfee', $allOptions)) {
                $po = $allOptions['kbcodwithfee'][0];
                $order->module = $po->getModuleName();
                $module = \Module::getInstanceByName($order->module);
                $order->payment = $module->displayName;

                $formHtml = $po->getForm();
                if (preg_match('/name="order_confirm"\s+value="([^"]+)"/', $formHtml, $m1)) {
                    ContextHelper::setCookie('kbcodwithfee_access_token', $m1[1]);
                }
                if (preg_match('/id="total_fee_fee_profile_payment-option-(\d+)"/', $formHtml, $m2)) {
                    ContextHelper::setCookie('kbcodwithfee_payment_id', $m2[1]);
                }
                if (preg_match('/name="total_fee_fee_profile"\s+value="([^"]+)"/', $formHtml, $m3)) {
                    ContextHelper::setCookie('kbcodwithfee_fee', $m3[1]);
                }

                $query = 'SELECT order_status FROM ' . _DB_PREFIX_ . "payment_method_cod_fee WHERE id_payment = '" . pSQL(ContextHelper::getCookie('kbcodwithfee_payment_id',0)) . "'";
                $order_state_data = \Db::getInstance()->getRow($query);
                $modules_order_status = $order_state_data['order_status'] ?? $this->findCashOnDeliveryOrderStatusId();
                if ($modules_order_status) {
                    $params['order_status'] = $modules_order_status;
                }

                $_POST['order_confirm'] = ContextHelper::getCookie('kbcodwithfee_access_token','');
            }
        } elseif ($orderReq['payment']['id'] == 'cashondeliveryplus') {
            if (array_key_exists('cashondeliveryplus', $allOptions)) {
                $po = $allOptions['cashondeliveryplus'][0];
                $order->module = $po->getModuleName();
                $module = \Module::getInstanceByName($order->module);
                $order->payment = $module->displayName;
                $config = \Configuration::getMultiple(['COD_FEE', 'COD_FEEFREE']);
                $fee = $config['COD_FEE'];
                $feefree = $config['COD_FEEFREE'];
                if ($fee > 0) {
                    if ($feefree > 0 && $feefree > $params['total_paid']) {
                        $fee = 0;
                    }
                    $params['total_paid'] += $fee;
                }
                $modules_order_status = \Configuration::get('PS_OS_PREPARATION') ?: $this->findCashOnDeliveryOrderStatusId();
                if ($modules_order_status) {
                    $params['order_status'] = $modules_order_status;
                }
            }
        } elseif ($orderReq['payment']['id'] == 'ps_cashondelivery') {
            if (array_key_exists('ps_cashondelivery', $allOptions)) {
                $po = $allOptions['ps_cashondelivery'][0];
                $order->module = $po->getModuleName();
                $order->payment = $po->getCallToActionText();
                if (\Configuration::get(Simpler::SHOW_DETAILED_PAYMENT_INFO)) {
                    $order->payment = Simpler::PAYMENT_METHOD_NAME . ' (COD)';
                }

                $modules_order_status = $this->findCashOnDeliveryOrderStatusId();
                if ($modules_order_status) {
                    $params['order_status'] = $modules_order_status;
                }
                if (class_exists('Ets_payment_with_fee')) {
                    ContextHelper::setCookie('ets_payment_module_name', 'ps_cashondelivery');
                }
            }
        } elseif (strpos(strtolower($orderReq['payment']['id']), 'ets_payment_with_fee') !== false) {
            $etsPaymentMethodId = explode('/', $orderReq['payment']['id'])[1];
            if (array_key_exists('ets_payment_with_fee', $allOptions)) {
                $po = null;
                foreach ($allOptions['ets_payment_with_fee'] as $ptmp) {
                    foreach ($ptmp->getInputs() as $pinp) {
                        if ($pinp['name'] == 'id_payment_method' && $pinp['value'] == $etsPaymentMethodId) {
                            $po = $ptmp;
                            break 2;
                        }
                    }
                }
                $order->module = $po->getModuleName();
                $order->payment = $po->getCallToActionText();
                if (\Configuration::get(Simpler::SHOW_DETAILED_PAYMENT_INFO)) {
                    $order->payment = Simpler::PAYMENT_METHOD_NAME . ' (COD)';
                }
                ContextHelper::setCookie('id_payment_method', $etsPaymentMethodId);
                ContextHelper::setCookie('ets_payment_module_name', 'ets_payment_with_fee');
            }
        }
    }

    protected function callCodAfterOrderSubmit(array &$params)
    {
        if (!array_key_exists('order_request', $params)) {
            return;
        }

        if (!array_key_exists('order', $params)) {
            return;
        }

        $orderReq = $params['order_request'];
        $order = $params['order'];

        if ($order && $order->id > 0) {
            if (isset($orderReq['payment']) && isset($orderReq['payment']['id'])) {
                if ($orderReq['payment']['id'] == 'kbcodwithfee') {
                    $sql = 'INSERT INTO ' . _DB_PREFIX_ . "orders_cod_fee VALUES('', '" . (int) $order->id . "', '" . (int) ContextHelper::getCookie('kbcodwithfee_payment_id', 0) . "', now(), now())";
                    $res = \Db::getInstance()->execute($sql);
                }
            }
        }
    }

    protected function callCodAfterAddCustomerToQuote($cart)
    {
        if (\Module::isEnabled('kbcodwithfee')) {
            $module = \Module::getInstanceByName('kbcodwithfee');
            if ($module && $module->active) {
                if (!$cart->id_customer) {
                    $placeholderCustomer = $this->getPlaceholderCustomer();
                    $cart->id_customer = $placeholderCustomer->id;
                }
            }
        }
    }

    protected function getPlaceholderCustomer()
    {
        $email = 'placeholder@simpler.so';
        $id = \Customer::customerExists($email, true);
        if ($id > 0) {
            return new \Customer($id);
        } else {
            $newCustomer = new \Customer();
            $newCustomer->email = $email;
            $newCustomer->passwd = md5(time() . _COOKIE_KEY_);
            $newCustomer->firstname = 'Simpler';
            $newCustomer->lastname = 'Placeholder';
            $newCustomer->add();

            return $newCustomer;
        }
    }

    protected function callCodBeforePaymentOptions($params)
    {
        if (\Module::isEnabled('kbcodwithfee')) {
            $module = \Module::getInstanceByName('kbcodwithfee');
            if ($module && $module->active) {
                ContextHelper::smartyAssign('link', ContextHelper::getLink());
            }
        }
    }

    protected function findCashOnDeliveryOrderStatusId()
    {
        $statuses = \OrderState::getOrderStates((int) ContextHelper::getLanguageId());
        foreach ($statuses as $status) {
            if ($status['module_name'] == 'ps_cashondelivery') {
                return (int) $status['id_order_state'];
            }
        }

        $sql = 'SELECT id_order_state FROM ' . _DB_PREFIX_ . 'order_state WHERE template = "cashondelivery" LIMIT 1';
        $result = \Db::getInstance()->getValue($sql);

        if ($result) {
            return (int) $result;
        }

        return null;
    }
}
