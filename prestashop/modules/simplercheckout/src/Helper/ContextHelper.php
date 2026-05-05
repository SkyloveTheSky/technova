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

namespace Simpler\Checkout\Helper;

if (!defined('_PS_VERSION_')) {
    exit;
}

class ContextHelper
{
    public static function isPS9()
    {
        if (version_compare(_PS_VERSION_, '9.0.0', '>=')) {
            return true;
        }

        return false;
    }

    public static function getLegacyContext()
    {
        if (self::isPS9()) {
            try {
                $container = \PrestaShop\PrestaShop\Adapter\ServiceLocator::get(
                    '\Symfony\Component\DependencyInjection\ContainerInterface'
                );

                if ($container->has('prestashop.adapter.legacy.context')) {
                    return $container->get('prestashop.adapter.legacy.context');
                }
            } catch (\Exception $e) {
                // fallback
            }
        }

        return \Context::getContext();
    }

    public static function getLanguageId()
    {
        if (self::isPS9()) {
            try {
                $container = \PrestaShop\PrestaShop\Adapter\ServiceLocator::get(
                    '\Symfony\Component\DependencyInjection\ContainerInterface'
                );

                if ($container && $container->has('prestashop.core.context.language')) {
                    $languageContext = $container->get('prestashop.core.context.language');

                    return $languageContext->getId();
                }
            } catch (\Exception $e) {
                // fallback
            }
        }

        return self::getLegacyContext()->language->id;
    }

    public static function getCustomerId()
    {
        $context = self::getLegacyContext();
        if (self::isPS9()) {
            try {
                $customer = $context->customer ?? null;
                return $customer ? (int) $customer->id : 0;
            } catch (\Exception $e) {
                // fallback
            }
        }

        return isset($context->customer->id) ? (int) $context->customer->id : 0;
    }

    public static function setCookie($name, $value)
    {
        $context = self::getLegacyContext();
        if (self::isPS9()) {
            try {
                $cookie = $context->getCookie();
                if ($cookie) {
                    $cookie->__set($name, $value);
                    $cookie->write();

                    return;
                }
            } catch (\Exception $e) {
                // fallback
            }
        }

        $context->cookie->{$name} = $value;
        $context->cookie->write();
    }

    public static function getCookie($name, $default = null)
    {
        $context = self::getLegacyContext();

        if (self::isPS9()) {
            try {
                $cookie = $context->getCookie();
                if ($cookie) {
                    $value = $cookie->__get($name);

                    return $value !== null ? $value : $default;
                }
            } catch (\Exception $e) {
                // fallback
            }
        }

        if (isset($context->cookie->{$name})) {
            return $context->cookie->{$name};
        }

        return $default;
    }

    public static function smartyAssign($name, $value)
    {
        $context = self::getLegacyContext();
        if (self::isPS9()) {
            try {
                $smarty = $context->getSmarty();
                $smarty->assign($name, $value);

                return;
            } catch (\Exception $e) {
                // fallback
            }
        }

        $context->smarty->assign($name, $value);
    }

    public static function getLink()
    {
        $context = self::getLegacyContext();

        return $context->link;
    }

    public static function setVariablesToLegacyContext(array $variables)
    {
        $context = self::getLegacyContext();
        foreach ($variables as $name => $value) {
            $context->{$name} = $value;
        }
    }
}
