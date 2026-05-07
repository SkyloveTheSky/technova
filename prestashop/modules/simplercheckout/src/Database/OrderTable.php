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

namespace Simpler\Checkout\Database;

if (!defined('_PS_VERSION_')) {
    exit;
}

class OrderTable
{
    public const NAME = 'simplercheckout_order';

    public static function create(): string
    {
        return 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . self::NAME . '` (
            `id_order` int(10) unsigned NOT NULL ,
            `id_simpler` varchar(255) NOT NULL,
            `id_shop` int unsigned NOT NULL,
            PRIMARY KEY (`id_order`),
            UNIQUE `UNIQUE_SIMPLER_ID` (`id_simpler` )
            ) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=UTF8;
        ';
    }

    public static function drop(): string
    {
        return 'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . self::NAME . '`';
    }

    public static function findOrderIdBySimplerId(string $simplerId): int
    {
        $query = new \DbQuery();
        $query->select('id_order');
        $query->from(self::NAME);
        $query->where("id_simpler = '" . pSQL($simplerId) . "'");

        return (int) \Db::getInstance()->getValue($query);
    }

    public static function insertOrder(int $orderId, string $simplerId, int $shopId): void
    {
        \Db::getInstance()->insert(
            self::NAME,
            [
                'id_order'   => $orderId,
                'id_simpler' => pSQL($simplerId),
                'id_shop'    => $shopId,
            ],
            false,
            false
        );
    }
}
