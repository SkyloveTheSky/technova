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

use Simpler\Checkout\Controller\WebhookController;
use Simpler\Checkout\Controller\SimplerFrontController;
use Simpler\Checkout\Service\WebhookService;
use Symfony\Component\HttpFoundation\JsonResponse;

class SimplerCheckoutWebhooksModuleFrontController extends SimplerFrontController
{
    /**
     * @throws PrestaShopDatabaseException
     * @throws PrestaShopException
     */
    public function handle(): JsonResponse
    {
        ob_start();
        $controller = new WebhookController(
            $this->request,
            new WebhookService($this->context)
        );
        $response = $controller->handle();
        $unwanted_output = ob_get_clean();
        if (!empty($unwanted_output)) {
            \PrestaShopLogger::addLog('Simpler Checkout | Discarded unwanted output on submit: ' . $unwanted_output, 2, 0);
        }
        return $response;
    }
}
