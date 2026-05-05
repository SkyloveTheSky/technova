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

use Simpler\Checkout\Database\OrderTable;

if (!defined('_PS_VERSION_')) {
    exit;
}

class ReportingService
{
    /**
     * @return array
     *
     * @throws \PrestaShopDatabaseException
     */
    public function get(string $from, int $pageLimit, int $currentPage): array
    {
        $query = new \DbQuery();
        $query->select('o.id_order, o.payment');
        $query->select('CASE WHEN c.is_guest = 0 THEN 1 WHEN c.is_guest = 1 THEN 0 END AS customer_id');
        $query->select('cntr.iso_code as country_code');
        $query->select('COUNT(od.product_quantity) as cart_size');
        $query->select('o.total_paid');
        $query->select('o.date_add');
        $query->select('so.id_simpler');

        $query->from('orders', 'o');

        $query->join('JOIN ' . _DB_PREFIX_ . 'order_detail od ON od.id_order = o.id_order and o.date_add > \'' . pSQL($from) . '\'');
        $query->leftJoin('customer', 'c', 'c.id_customer = o.id_customer');
        $query->leftJoin('address', 'a', 'o.id_address_delivery = a.id_address');
        $query->leftJoin('country', 'cntr', 'a.id_country = cntr.id_country');
        $query->leftJoin(OrderTable::NAME, 'so', 'so.id_order = o.id_order');

        $query->groupBy('o.id_order');

        $query->orderBy('o.date_add DESC');

        $offset = 0;
        if ($currentPage > 1) {
            $offset = ($currentPage - 1) * $pageLimit;
        }
        $query->limit($pageLimit, $offset);

        $result = \Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($query);

        $totalPages = self::getTotalPages($from, $pageLimit);

        $orders = [];
        foreach ($result as $order) {
            $orders[] = [
                'remote_order_id' => (int) $order['id_order'],
                'payment_method' => (string) ($order['payment'] ?? 'N/A'),
                'customer_id' => (int) ($order['customer_id'] ?? 0),
                'country_code' => (string) ($order['country_code'] ?? 'N/A'),
                'cart_size' => (int) ($order['cart_size'] ?? 0),
                'total_paid' => (float) ($order['total_paid'] ?? 0),
                'date_add' => (string) $order['date_add'],
                'simpler_id' => (string) ($order['id_simpler'] ?? ''),
            ];
        }

        return [
            'items' => $orders,
            'total_pages' => $totalPages,
        ];
    }

    /**
     * @return int
     *
     * @throws \PrestaShopDatabaseException
     */
    protected static function getTotalPages(string $from, int $pageLimit): int
    {
        $query = new \DbQuery();
        $query->select('COUNT(*)');
        $query->from('orders');
        $query->where('date_add > \'' . pSQL($from) . '\'');
        $result = (int) \Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue($query);

        return (int) ceil($result / $pageLimit);
    }
}
