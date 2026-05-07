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

use Simpler\Checkout\Exception\UserNotFoundException;
use Simpler\Checkout\Simpler;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class CustomerService
{
    public function getCustomerBySession($sid)
    {
        $secret = \Configuration::get(Simpler::APP_PASSWORD_KEY);
        if (!$secret || !$sid) {
            throw new BadRequestHttpException('invalid sid or secret');
        }

        $cid = OpenSSLEncrypt::decrypt($sid, $secret);
        $customer = new \Customer($cid);
        if (!\Validate::isLoadedObject($customer) || $customer->is_guest) {
            throw new UserNotFoundException('user not found');
        }

        return $this->serializeCustomer($customer);
    }

    public function getCustomerByEmail($email)
    {
        $customer = new \Customer();
        $customer = $customer->getByEmail($email);
        if (empty($customer->id) || $customer->is_guest) {
            throw new UserNotFoundException('user not found');
        }

        return $this->serializeCustomer($customer);
    }

    private function serializeCustomer($customer)
    {
        $response = [
            'customer' => [
                'first_name' => $customer->firstname,
                'last_name' => $customer->lastname,
                'email' => $customer->email,
            ],
        ];

        foreach ($customer->getSimpleAddresses() as $address) {
            $addr = new \CustomerAddress($address['id']);
            if ($addr->deleted) {
                continue;
            }
            $response['addresses'][] = [
                'first_name' => $addr->firstname,
                'last_name' => $addr->lastname,
                'phone' => $addr->phone_mobile ?: $addr->phone,
                'street' => $addr->address1,
                'city' => $addr->city,
                'postcode' => $addr->postcode,
                'country' => (new \Country($addr->id_country))->iso_code,
                'notes' => $addr->address2,
                'dni' => $addr->dni,
            ];
        }

        return $response;
    }
}
