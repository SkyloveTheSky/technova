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

use PrestaShop\PrestaShop\Adapter\Entity\Cart;
use PrestaShop\PrestaShop\Adapter\Entity\Currency;
use PrestaShop\PrestaShop\Adapter\Entity\Order;
use PrestaShop\PrestaShop\Adapter\Entity\PaymentOptionsFinder;
use PrestaShop\PrestaShop\Adapter\Entity\Shop;
use Simpler\Checkout\Compatibility\PickupPointsModules;
use Simpler\Checkout\Compatibility\DiscountModules;
use Simpler\Checkout\Database\OrderTable;
use Simpler\Checkout\Exception\InapplicableCouponException;
use Simpler\Checkout\Simpler;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Simpler\Checkout\Helper\OrderHelper;

class OrderService
{
    use PickupPointsModules;
    use DiscountModules;

    /**
     * @var \Context
     */
    private $context;

    public function __construct(\Context $context)
    {
        $this->context = $context;
    }

    /**
     * @return array{id: string, reference: string}
     */
    public function submit(array $orderReq, array $user, ?array $invoice, $shopId): array
    {
        \ObjectModel::disableCache();

        $simplerId = $orderReq['simpler_id'] ?? null;
        if ($order = $this->existingOrder($simplerId)) {
            return ['id' => (string) $order->id, 'reference' => $order->reference];
        }

        $customer = $this->createCustomer($user);
        $cart = CartService::createCart($this->context, $orderReq['currency'], $shopId, $customer->id);
        // reload the cart
        $this->context->cart = $cart = new Cart($cart->id);
        $this->context->currency = new Currency($cart->id_currency);
        $cart->id_customer = $customer->id;
        $this->context->customer = $customer;
        $cart->id_lang = $this->context->language->id;
        $this->context->shop = new \Shop($shopId);

        if (array_key_exists('metadata', $orderReq)) {
            $metadata = array_column($orderReq['metadata'], 'value', 'key');
            $this->applyMetaDataToDiscountModules($metadata);
            $cart->save();
        }

        CartService::addProducts($cart, $orderReq['items']);
        $couponAdded = CartService::addCoupon($cart, $orderReq['coupon'] ?? null);

        if (array_key_exists('addons', $orderReq)) {
            \Hook::exec('actionSimplerCheckoutOrderAddons', ['cart' => &$cart, 'order_request' => $orderReq]);
        }

        if (!$cart->isVirtualCart()) {
            if (!isset($orderReq['ship_to'])) {
                throw new BadRequestHttpException('missing address in request object');
            }
            $this->addAddress($cart, $orderReq['ship_to'], $shopId);
            $this->setShippingMethod($cart, $orderReq['shipping_method_id'] ?? '');
        }

        if (!$couponAdded) {
            $couponCode = $orderReq['coupon'];
            $couponAdded = CartService::addCoupon($cart, $couponCode);
            if (!$couponAdded) {
                throw new InapplicableCouponException("cannot apply coupon '$couponCode'");
            }
        }

        $boxNow = $orderReq['box_now'] ?? [];
        if ($boxNow && \Module::isEnabled('boxnow')) {
            $this->saveBoxNowDeliveryData($boxNow, $cart->id);
        }

        $pickupPoint = $orderReq['pickup_point'] ?? [];
        if ($pickupPoint) {
            $this->savePickupPointToOrder($pickupPoint, $cart);
        }

        $order = new Order();
        $order->id_cart = $cart->id;
        $order->id_customer = $cart->id_customer;
        $order_status = OrderHelper::getDefaultSuccessStatusId($cart->id_lang, $shopId);

        $total_paid = $cart->getOrderTotal();
        if (array_key_exists('payment', $orderReq)) {
            \Hook::exec('actionSimplerCheckoutBeforePaymentOptions', ['cart' => &$cart, 'total_paid' => &$total_paid]);
            $poFinder = new PaymentOptionsFinder();
            $allOptions = $poFinder->find();
            \Hook::exec('actionSimplerCheckoutOrderPayment', ['order' => &$order, 'order_status' => &$order_status, 'payment_options' => $allOptions, 'order_request' => $orderReq, 'payment' => $orderReq['payment'], 'total_paid' => &$total_paid]);
        } else {
            $order->module = 'simplercheckout';
            $order->payment = Simpler::PAYMENT_METHOD_NAME;
            if (\Configuration::get(Simpler::SHOW_DETAILED_PAYMENT_INFO)) {
                $order->payment = Simpler::PAYMENT_METHOD_NAME . (isset($orderReq['payment_method']) ? ' (' . $orderReq['payment_method'] . ')' : '');
            }
        }
        \Hook::exec('actionSimplerCheckoutOrderStatus', ['order' => &$order, 'order_status' => &$order_status, 'order_request' => $orderReq]);

        /** @var \PaymentModule $payment_module */
        $payment_module = \Module::getInstanceByName($order->module);
        // Use @ to suppress notices
        @$payment_module->validateOrder(
            $cart->id,
            (int) $order_status,
            $total_paid,
            $order->payment,
            null,
            [],
            null,
            true,
            $customer->secure_key,
            new Shop($shopId)
        );
        $order = new Order($payment_module->currentOrder);

        $message = $orderReq['ship_to']['notes'] ?? '';
        if (!empty($message)) {
            $this->createMessage($order, $customer, $message);
        }

        $simplerDiscount = $orderReq['simpler_discount']['amount_cents'] ?? 0;
        if ($simplerDiscount) {
            $this->addSimplerDiscount($order, $simplerDiscount);
        }
        \Hook::exec('actionSimplerCheckoutSubmitOrder', ['order' => &$order, 'invoice' => $invoice, 'order_request' => $orderReq]);
        $this->createSimplerOrder($order->id, $simplerId, $shopId);

        return ['id' => (string) $order->id, 'reference' => $order->reference];
    }

    /**
     * @throws \PrestaShopException
     */
    protected function addSimplerDiscount(Order $order, $amount)
    {
        $simplerDiscount = Money::fromCents($amount);
        $order->addCartRule(0, Simpler::DISCOUNT_NAME, [
            'tax_incl' => $simplerDiscount,
            'tax_excl' => $simplerDiscount,
        ]);
        $order->total_paid_tax_incl = \Tools::ps_round($order->total_paid_tax_incl - $simplerDiscount, 2);
        $order->total_paid_tax_excl = \Tools::ps_round($order->total_paid_tax_excl - $simplerDiscount, 2);
        $order->total_paid = $order->total_paid_tax_incl;
        $order->save();
    }

    /**
     * @throws \PrestaShopException
     */
    protected function createCustomer($user)
    {
        $id = \Customer::customerExists($user['email'], true);

        if ($id === false) {
            throw new BadRequestHttpException("email '{$user['email']}' is invalid");
        }

        if ($id !== 0) {
            return new \Customer($id);
        }
        $is_guest = (bool) ($user['is_guest'] ?? false);
        $customer = new \Customer();
        $customer->email = $user['email'];
        $customer->firstname = $user['first_name'];
        $customer->lastname = $user['last_name'];
        $customer->is_guest = $is_guest;
        $customer->id_default_group = (int) \Configuration::get('PS_CUSTOMER_GROUP');
        $customer->passwd = md5(time() . _COOKIE_KEY_);
        $customer->newsletter = !$is_guest;
        $customer->optin = !$is_guest;
        $customer->add();

        return new \Customer($customer->id);
    }

    /**
     * @throws \PrestaShopException
     */
    protected function addAddress(Cart $cart, array $address, $shopId)
    {
        $country = CartService::getCountry($address['country'], $shopId);
        $address = CartService::createAddress(
            $address['first_name'],
            $address['last_name'],
            $address['street'],
            $address['postcode'],
            $address['region'] ?? 0,
            $address['city'],
            $country,
            $address['phone'],
            $cart->id_customer,
            $address['dni'] ?? 'unavailable',
            $address['notes'] ?? null
        );

        CartService::addAddress($cart, $address);
        $cart->save();
    }

    protected function createMessage($order, $customer, $message)
    {
        try {
            $id_customer_thread = \CustomerThread::getIdCustomerThreadByEmailAndIdOrder(
                $customer->email,
                (int) $order->id
            );

            if (!$id_customer_thread) {
                $thread = new \CustomerThread();
                $thread->id_shop = (int) $order->id_shop;
                $thread->id_customer = (int) $order->id_customer;
                $thread->id_order = (int) $order->id;
                $thread->id_lang = (int) $order->id_lang;
                $thread->email = $customer->email;
                $thread->status = 'open';
                $thread->token = \Tools::passwdGen(12);
                $thread->id_contact = 0;
                $thread->add();

                $id_customer_thread = $thread->id;
            }

            $customerMessage = new \CustomerMessage();
            $customerMessage->id_customer_thread = (int) $id_customer_thread;
            $customerMessage->id_employee = 0;
            $customerMessage->message = $message;
            $customerMessage->private = 0;
            $customerMessage->add();
        } catch (\Exception $e) {
            // do nothing if message cannot be saved
        }
    }

    private function setShippingMethod(Cart $cart, string $method)
    {
        if ($method) {
            $cart->setDeliveryOption([$cart->id_address_delivery => $method . ',']);
        } else {
            $cart->setDeliveryOption(null);
        }
        $cart->save();
    }

    /**
     * @throws \PrestaShopException
     */
    protected function saveBoxNowDeliveryData(array $locker, $cartId)
    {
        if (!class_exists('BoxnowEntry')) {
            $file = _PS_MODULE_DIR_ . 'boxnow/classes/BoxnowEntry.php';
            if (file_exists($file)) {
                include_once $file;
            } else {
                throw new \Exception('missing BoxnowEntry.php file for saving Bow now order');
            }
        }

        if (!class_exists('BoxnowEntry')) {
            return false;
        }
        // As done by the BoxNow plugin in modules/boxnow/controllers/front/selection.php
        $boxNow = new \BoxnowEntry();
        $boxNow->id_cart = $cartId;
        $boxNow->locker_id = $locker['locker_id'];
        $boxNow->locker_address = $locker['address'];
        $boxNow->locker_post_code = $locker['postcode'];
        $boxNow->locker_name = $locker['name'] ?? '';
        $boxNow->submitted = false;
        $boxNow->save();
    }

    private function existingOrder($simplerId): ?Order
    {
        if (!$simplerId) {
            return null;
        }
        $orderId = OrderTable::findOrderIdBySimplerId($simplerId);
        return $orderId ? new Order($orderId) : null;
    }

    private function createSimplerOrder(int $orderId, $simplerId, int $shopId): void
    {
        if (!$simplerId) {
            return;
        }
        OrderTable::insertOrder($orderId, $simplerId, $shopId);
    }
}
