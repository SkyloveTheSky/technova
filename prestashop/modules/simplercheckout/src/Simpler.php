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

namespace Simpler\Checkout;

if (!defined('_PS_VERSION_')) {
    exit;
}

class Simpler
{
    // Credentials
    public const APP_ID_KEY = 'SIMPLER_CHECKOUT_APP_ID';
    public const APP_PASSWORD_KEY = 'SIMPLER_CHECKOUT_APP_PASSWORD';
    public const USE_SANDBOX_CONNECTION = 'SIMPLER_CHECKOUT_USE_SANDBOX';
    public const SHOW_DETAILED_PAYMENT_INFO = 'SIMPLER_SHOW_DETAILED_PAYMENT_INFO';
    public const EXPERIMENTAL_SPEEDUP_SKIP_OBJECT_MODEL_UPDATES = 'SIMPLER_EXPERIMENTAL_SPEEDUP_SKIP_OBJECT_MODEL_UPDATES';

    // Settings
    // Order's status when submitted via Simpler Checkout.
    public const ORDER_STATUS = 'SIMPLER_CHECKOUT_ORDER_STATUS';
    // Order's fallback status when none is selected.
    public const DEFAULT_ORDER_STATUS = 'PS_OS_WS_PAYMENT';

    public const PENDING_STATUS = 'SIMPLER_CHECKOUT_PENDING_STATUS';
    public const DEFAULT_PENDING_STATUS = 'SIMPLER_OS_PENDING';

    public const ERROR_STATUS = 'SIMPLER_CHECKOUT_ERROR_STATUS';
    public const DEFAULT_ERROR_STATUS = 'PS_OS_CANCELED';

    // List of product categories excluded from Simpler Checkout.
    public const EXCLUDED_PRODUCT_CATEGORIES = 'SIMPLER_EXCLUDED_PRODUCT_CATEGORIES_LIST';
    // urls
    public const PRODUCTION_SDK_URL = 'https://cdn.simpler.so/sdk/presta/simpler-checkout.js';
    public const STAGING_SDK_URL = 'https://cdn.simpler.so/sdk/staging/presta/simpler-checkout.js';

    public const TAKEOVER_CHECKOUT = 'SIMPLER_TAKEOVER_CHECKOUT';
    public const PRODUCTION_CHECKOUT_URL = 'https://checkout.simpler.so/';
    public const STAGING_CHECKOUT_URL = 'https://checkout.staging.simpler.so/';
    public const PRODUCTION_CART_REQUEST_URL = 'https://checkout.simpler.so/v1/carts';
    public const STAGING_CART_REQUEST_URL = 'https://checkout.staging.simpler.so/v1/carts';

    // Order's payment method label when processed by Simpler Checkout.
    public const PAYMENT_METHOD_NAME = 'Simpler Checkout';
    // Order's discount label when a Simpler Checkout discount is applied.
    public const DISCOUNT_NAME = 'Simpler Discount';

    public static function getSdkUrl()
    {
        return \Configuration::get(self::USE_SANDBOX_CONNECTION) ? self::STAGING_SDK_URL : self::PRODUCTION_SDK_URL;
    }

    public static function getCheckoutUrl()
    {
        return \Configuration::get(self::USE_SANDBOX_CONNECTION) ? self::STAGING_CHECKOUT_URL : self::PRODUCTION_CHECKOUT_URL;
    }

    public static function getCartRequestUrl()
    {
        return \Configuration::get(self::USE_SANDBOX_CONNECTION) ? self::STAGING_CART_REQUEST_URL : self::PRODUCTION_CART_REQUEST_URL;
    }
}
