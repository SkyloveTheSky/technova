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

namespace Simpler\Checkout\Exception;

if (!defined('_PS_VERSION_')) {
    exit;
}

use Symfony\Component\HttpKernel\Exception\HttpException;

class CartException extends HttpException
{
    private $errorCode;

    public function __construct(
        $errorCode,
        $message = null,
        \Exception $previous = null,
        $code = 0
    ) {
        $this->errorCode = $errorCode;

        parent::__construct(
            400,
            $message,
            $previous,
            [],
            $code
        );
    }

    public function getErrorCode()
    {
        return $this->errorCode;
    }
}
