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

use Simpler\Checkout\Exception\CartException;
use Simpler\Checkout\Exception\UnauthorizedException;
use Simpler\Checkout\Http\Request;
use Simpler\Checkout\Simpler;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

abstract class SimplerFrontController extends \ModuleFrontController
{
    /**
     * @var Request
     */
    protected $request;

    public function __construct()
    {
        $this->request = Request::createFromGlobals();

        parent::__construct();
    }

    abstract public function handle(): JsonResponse;

    public function init()
    {
        try {
            $this->request->convertJsonStringToArray();
        } catch (BadRequestHttpException $e) {
            $this->errorHttpResponse($e)->send();
            exit;
        }

        register_shutdown_function(function () {
            if ($response = self::handleShutdown()) {
                $response->send();
                exit;
            }
        });

        parent::init();
    }

    public function checkAccess()
    {
        // Disable module authentication when in Dev mode.
        if (self::isDevMode()) {
            return true;
        }

        try {
            $this->authenticateRequest();
            return true;
        } catch (UnauthorizedException $e) {
            $this->errorHttpResponse($e)->send();
            exit;
        }
    }

    protected static function errorHttpResponse(\Exception $e): JsonResponse
    {
        if (!$e instanceof HttpException) {
            $e = new HttpException(
                500,
                'uncaught Simpler Checkout exception: ' . $e->getMessage(),
                $e
            );
        }

        if ($e instanceof CartException) {
            $body['code'] = $e->getErrorCode();
        }

        if (self::isDevMode()) {
            $err = $e->getPrevious() ?: $e;
            $body['file'] = $err->getFile();
            $body['line'] = $err->getLine();
            $body['trace'] = $err->getTraceAsString();
        }

        $body['error'] = $e->getMessage();

        return new JsonResponse($body, $e->getStatusCode());
    }

    protected function authenticateRequest()
    {
        $secret = \Configuration::get(Simpler::APP_PASSWORD_KEY);
        // The use of function hash_hmac() is forbidden
        // https://www.prestashop.com/forums/topic/524301-validator-has-problem-with-hash_hmac-function/
        $computed = hash_hmac('sha1', $this->request->getContent(), $secret);
        if ($computed != $this->request->headers->get('x-simpler-crc')) {
            throw new UnauthorizedException('CRC Mismatch');
        }
    }

    public function postProcess()
    {
        try {
            $this->handle()->send();
        } catch (\Exception $e) {
            $this->errorHttpResponse($e)->send();
        } catch (\Error $e) {
            $res = new JsonResponse([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ], 500);
            $res->send();
        } finally {
            exit;
        }
    }

    protected static function isDevMode(): bool
    {
        if (defined('_PS_MODE_DEV_')) {
            return _PS_MODE_DEV_;
        }

        return true;
    }

    /**
     * Handle the PHP shutdown event.
     *
     * @return JsonResponse|null
     */
    protected static function handleShutdown(): ?JsonResponse
    {
        if (!is_null($error = error_get_last()) && self::isFatal($error['type'])) {
            return self::errorHttpResponse(new \Exception(json_encode($error)))->send();
        }

        return null;
    }

    protected static function isFatal($type): bool
    {
        return in_array($type, [E_COMPILE_ERROR, E_CORE_ERROR, E_ERROR, E_PARSE, E_USER_ERROR]);
    }
}
