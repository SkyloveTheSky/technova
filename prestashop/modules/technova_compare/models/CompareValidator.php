<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Class CompareValidator
 * Validates comparison rules and constraints
 */
class CompareValidator
{
    /**
     * @var Context
     */
    private Context $context;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->context = Context::getContext();
    }

    /**
     * Check if a product can be added to comparison
     */
    public function canAddProduct(int $idProduct, array $currentComparison): array
    {
        $errors = [];

        // Check if product exists and is active
        if (!$this->isProductValid($idProduct)) {
            $errors[] = 'Product not found or inactive';
        }

        // Check maximum products limit
        if (!$this->isWithinProductLimit(count($currentComparison))) {
            $errors[] = 'Maximum products limit reached';
        }

        // Check if already in comparison
        if (in_array($idProduct, $currentComparison, true)) {
            $errors[] = 'Product already in comparison';
        }

        // Check category restriction if enabled
        if (Configuration::get('TECHNOVA_COMPARE_SAME_CATEGORY')) {
            if (!$this->isSameCategory($idProduct, $currentComparison)) {
                $errors[] = 'Product category differs from comparison list';
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Check if product exists and is active
     */
    private function isProductValid(int $idProduct): bool
    {
        $product = new Product($idProduct);
        return $product->id > 0 && (bool) $product->active;
    }

    /**
     * Check if within product limit
     */
    private function isWithinProductLimit(int $currentCount): bool
    {
        $maxProducts = (int) Configuration::get('TECHNOVA_COMPARE_MAX_PRODUCTS');
        return $currentCount < $maxProducts;
    }

    /**
     * Check if product belongs to same category
     */
    private function isSameCategory(int $idProduct, array $currentComparison): bool
    {
        if (empty($currentComparison)) {
            return true; // First product, always valid
        }

        $product = new Product($idProduct);
        $idCategory = (int) $product->id_category_default;

        foreach ($currentComparison as $comparedProductId) {
            $comparedProduct = new Product((int) $comparedProductId);
            if ((int) $comparedProduct->id_category_default !== $idCategory) {
                return false;
            }
        }

        return true;
    }

    /**
     * Validate product IDs array
     */
    public function validateProductIds(array $productIds): array
    {
        $errors = [];
        $validIds = [];

        foreach ($productIds as $id) {
            $id = (int) $id;

            if (!$id) {
                $errors[] = "Invalid product ID: {$id}";
                continue;
            }

            if (!$this->isProductValid($id)) {
                $errors[] = "Product {$id} not found or inactive";
                continue;
            }

            $validIds[] = $id;
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'validIds' => array_unique($validIds),
        ];
    }

    /**
     * Get maximum products allowed
     */
    public function getMaxProducts(): int
    {
        return (int) Configuration::get('TECHNOVA_COMPARE_MAX_PRODUCTS');
    }

    /**
     * Check if same category restriction is enabled
     */
    public function isSameCategoryRestricted(): bool
    {
        return (bool) Configuration::get('TECHNOVA_COMPARE_SAME_CATEGORY');
    }

    /**
     * Validate CSRF token
     */
    public function validateCsrfToken(string $token): bool
    {
        return hash_equals((string) Tools::getToken(false), $token);
    }
}
