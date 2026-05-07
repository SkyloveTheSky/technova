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

use Simpler\Checkout\Http\Request;
use Simpler\Checkout\Service\ProductFeedService;
use Symfony\Component\HttpFoundation\JsonResponse;

if (!defined('_PS_VERSION_')) {
    exit;
}

class ProductFeedController
{
    /**
     * @var ProductFeedService
     */
    private $productFeedService;
    /**
     * @var Request
     */
    private $request;

    public function __construct(Request $request, ProductFeedService $productFeedService)
    {
        $this->request = $request;
        $this->productFeedService = $productFeedService;
    }

    /**
     * @return JsonResponse
     */
    public function handle(): JsonResponse
    {
        $response['request_id'] = $this->request->get('request_id');
        $page = $this->productFeedService->getPage(
            $this->request->get('page') ?: 1,
            $this->request->get('per_page') ?: 50,
            $this->request->getShopId() ?: \Configuration::get('PS_SHOP_DEFAULT')
        );

        $response['products'] = $page['products'];
        $response['page'] = $page['page'];
        $response['per_page'] = $page['per_page'];
        return new JsonResponse($response);
    }
}
