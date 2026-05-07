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

final class OpenSSLEncrypt
{
    private const CIPHER = 'aes-128-cbc';

    public static function encrypt($plaintext, $key)
    {
        if (!extension_loaded('openssl')) {
            throw new \Exception('cannot query user by session id - missing openssl extension');
        }

        $ivlen = openssl_cipher_iv_length(self::CIPHER);
        $iv = random_bytes($ivlen);
        $ciphertextRaw = openssl_encrypt($plaintext, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv);
        if ($ciphertextRaw === false) {
            return null;
        }

        return rtrim(strtr(base64_encode($iv . $ciphertextRaw), '+/', '-_'), '=');
    }

    public static function decrypt($ciphertext, $key)
    {
        if (!extension_loaded('openssl')) {
            throw new \Exception('openssl extension is not loaded');
        }

        $ciphertext = strtr($ciphertext, '-_', '+/');
        $remainder = strlen($ciphertext) % 4;
        if ($remainder) {
            $ciphertext .= str_repeat('=', 4 - $remainder);
        }
        $ciphertext = base64_decode($ciphertext);

        $cipher = 'aes-128-cbc';
        $ivlen = openssl_cipher_iv_length($cipher);
        $iv = substr($ciphertext, 0, $ivlen);
        $ciphertextRaw = substr($ciphertext, $ivlen);

        return openssl_decrypt($ciphertextRaw, $cipher, $key, OPENSSL_RAW_DATA, $iv);
    }
}
