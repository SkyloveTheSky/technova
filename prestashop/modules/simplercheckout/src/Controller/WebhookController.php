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
use Simpler\Checkout\Service\WebhookService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

class WebhookController
{
    /**
     * @var WebhookService
     */
    private $webhookService;
    /**
     * @var Request
     */
    private $request;

    public function __construct(Request $request, $webhookService)
    {
        $this->request = $request;
        $this->webhookService = $webhookService;
    }

    /**
     * @return JsonResponse
     */
    public function handle(): JsonResponse
    {
        $response['id'] = $this->request->get('id');
        
        $success = $this->webhookService->execute($this->request);
        $response['success'] = $success;
        
        \PrestaShopLogger::addLog('Simpler Checkout | Webhook: ' . json_encode($response), 2, 0);
        return new JsonResponse($response);
    }
}
