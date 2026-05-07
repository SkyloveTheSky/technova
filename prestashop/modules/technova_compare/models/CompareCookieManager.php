<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * CompareCookieManager
 *
 * Persiste la liste de comparaison via le cookie PrestaShop.
 * Rôle : persistance long-terme (entre sessions/onglets).
 * Source de vérité pour la session en cours : CompareSessionManager.
 *
 * On utilise l'objet Cookie de PS (pas setcookie()) pour éviter
 * "headers already sent" en contexte AJAX.
 * write() est appelé explicitement après chaque modification pour
 * forcer l'écriture même quand on termine avec die().
 */
class CompareCookieManager
{
    private const COOKIE_KEY = 'technova_compare_products';

    private function getPsCookie(): Cookie
    {
        return Context::getContext()->cookie;
    }

    public function getProducts(): array
    {
        $cookie = $this->getPsCookie();
        $raw    = isset($cookie->{self::COOKIE_KEY})
            ? (string) $cookie->{self::COOKIE_KEY}
            : '';

        if ($raw === '' || $raw === 'null') {
            return [];
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? array_values(array_map('intval', $decoded)) : [];
    }

    public function addProduct(int $idProduct): bool
    {
        $products = $this->getProducts();

        if (in_array($idProduct, $products, true)) {
            return false;
        }

        $products[] = $idProduct;
        return $this->saveProducts($products);
    }

    public function removeProduct(int $idProduct): bool
    {
        $products = $this->getProducts();
        $key      = array_search($idProduct, $products, true);

        if ($key === false) {
            return false;
        }

        unset($products[$key]);
        return $this->saveProducts(array_values($products));
    }

    public function hasProduct(int $idProduct): bool
    {
        return in_array($idProduct, $this->getProducts(), true);
    }

    public function getCount(): int
    {
        return count($this->getProducts());
    }

    public function clear(): bool
    {
        return $this->saveProducts([]);
    }

    /**
     * Sync cookie to match the session list exactly.
     * Called after every write operation so cookie stays consistent.
     */
    public function syncFromSession(CompareSessionManager $sessionManager): void
    {
        $this->saveProducts($sessionManager->getProducts());
    }

    private function saveProducts(array $products): bool
    {
        $cookie = $this->getPsCookie();
        $cookie->{self::COOKIE_KEY} = json_encode(array_values($products));
        // Force write even in AJAX context (where PS dispatch won't call write())
        $cookie->write();
        return true;
    }
}
