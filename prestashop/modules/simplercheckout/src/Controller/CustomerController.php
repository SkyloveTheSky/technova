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

namespace Simpler\Checkout\Controller;

if (!defined('_PS_VERSION_')) {
    exit;
}

use Simpler\Checkout\Http\Request;
use Simpler\Checkout\Service\CustomerService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class CustomerController
{
    /** @var Request */
    private $request;
    /** @var CustomerService */
    private $customerService;

    public function __construct(Request $request, CustomerService $customerService)
    {
        $this->request = $request;
        $this->customerService = $customerService;
    }

    public function handle(): JsonResponse
    {
        if (!empty($this->request->get('session_id'))) {
            $response = $this->customerService->getCustomerBySession($this->request->get('session_id'));
        } elseif (!empty($this->request->get('email'))) {
            $response = $this->customerService->getCustomerByEmail($this->request->get('email'));
        } else {
            throw new BadRequestHttpException('invalid customer request');
        }

        $response['request_id'] = $this->request->get('request_id');

        return new JsonResponse($response);
    }
}
