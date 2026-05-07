<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Class CompareRepository
 * Manages database operations for product comparisons
 */
class CompareRepository
{
    /**
     * @var Db
     */
    private Db $db;

    /**
     * @var string
     */
    private string $table = 'technova_compare';

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->db = Db::getInstance();
    }

    /**
     * Add product to compare list in database
     */
    public function addProduct(
        int $idProduct,
        ?int $idCustomer = null,
        ?int $idGuest = null
    ): bool {
        $sql = 'INSERT INTO `' . _DB_PREFIX_ . $this->table . '`
                (id_customer, id_guest, id_product, date_add)
                VALUES
                (' . ($idCustomer ? (int) $idCustomer : 'NULL') . ',
                 ' . ($idGuest ? (int) $idGuest : 'NULL') . ',
                 ' . (int) $idProduct . ',
                 NOW())';

        return (bool) $this->db->execute($sql);
    }

    /**
     * Remove product from compare list
     */
    public function removeProduct(
        int $idProduct,
        ?int $idCustomer = null,
        ?int $idGuest = null
    ): bool {
        $sql = 'DELETE FROM `' . _DB_PREFIX_ . $this->table . '`
                WHERE id_product = ' . (int) $idProduct;

        if ($idCustomer) {
            $sql .= ' AND id_customer = ' . (int) $idCustomer;
        } elseif ($idGuest) {
            $sql .= ' AND id_guest = ' . (int) $idGuest;
        }

        return (bool) $this->db->execute($sql);
    }

    /**
     * Get all products in comparison for a customer
     */
    public function getCustomerProducts(int $idCustomer): array
    {
        $sql = 'SELECT id_product FROM `' . _DB_PREFIX_ . $this->table . '`
                WHERE id_customer = ' . (int) $idCustomer . '
                ORDER BY date_add DESC';

        $results = $this->db->executeS($sql);
        return $results ? array_map(fn($row) => (int) $row['id_product'], $results) : [];
    }

    /**
     * Get all products in comparison for a guest
     */
    public function getGuestProducts(int $idGuest): array
    {
        $sql = 'SELECT id_product FROM `' . _DB_PREFIX_ . $this->table . '`
                WHERE id_guest = ' . (int) $idGuest . '
                ORDER BY date_add DESC';

        $results = $this->db->executeS($sql);
        return $results ? array_map(fn($row) => (int) $row['id_product'], $results) : [];
    }

    /**
     * Check if product is in comparison for customer
     */
    public function hasCustomerProduct(int $idCustomer, int $idProduct): bool
    {
        $sql = 'SELECT id_compare FROM `' . _DB_PREFIX_ . $this->table . '`
                WHERE id_customer = ' . (int) $idCustomer . '
                AND id_product = ' . (int) $idProduct . '
                LIMIT 1';

        return (bool) $this->db->getValue($sql);
    }

    /**
     * Check if product is in comparison for guest
     */
    public function hasGuestProduct(int $idGuest, int $idProduct): bool
    {
        $sql = 'SELECT id_compare FROM `' . _DB_PREFIX_ . $this->table . '`
                WHERE id_guest = ' . (int) $idGuest . '
                AND id_product = ' . (int) $idProduct . '
                LIMIT 1';

        return (bool) $this->db->getValue($sql);
    }

    /**
     * Count products in comparison
     */
    public function countCustomerProducts(int $idCustomer): int
    {
        $sql = 'SELECT COUNT(*) FROM `' . _DB_PREFIX_ . $this->table . '`
                WHERE id_customer = ' . (int) $idCustomer;

        return (int) $this->db->getValue($sql);
    }

    /**
     * Count products in comparison for guest
     */
    public function countGuestProducts(int $idGuest): int
    {
        $sql = 'SELECT COUNT(*) FROM `' . _DB_PREFIX_ . $this->table . '`
                WHERE id_guest = ' . (int) $idGuest;

        return (int) $this->db->getValue($sql);
    }

    /**
     * Clear all products for customer
     */
    public function clearCustomerProducts(int $idCustomer): bool
    {
        $sql = 'DELETE FROM `' . _DB_PREFIX_ . $this->table . '`
                WHERE id_customer = ' . (int) $idCustomer;

        return (bool) $this->db->execute($sql);
    }

    /**
     * Clear all products for guest
     */
    public function clearGuestProducts(int $idGuest): bool
    {
        $sql = 'DELETE FROM `' . _DB_PREFIX_ . $this->table . '`
                WHERE id_guest = ' . (int) $idGuest;

        return (bool) $this->db->execute($sql);
    }

    /**
     * Migrate guest comparison to customer on login
     */
    public function migrateGuestToCustomer(int $idGuest, int $idCustomer): bool
    {
        $sql = 'UPDATE `' . _DB_PREFIX_ . $this->table . '`
                SET id_customer = ' . (int) $idCustomer . ',
                    id_guest = NULL
                WHERE id_guest = ' . (int) $idGuest;

        return (bool) $this->db->execute($sql);
    }

    /**
     * Get recently compared products
     */
    public function getRecentProducts(int $limit = 10): array
    {
        $sql = 'SELECT DISTINCT id_product FROM `' . _DB_PREFIX_ . $this->table . '`
                ORDER BY date_add DESC
                LIMIT ' . (int) $limit;

        $results = $this->db->executeS($sql);
        return $results ? array_map(fn($row) => (int) $row['id_product'], $results) : [];
    }
}
