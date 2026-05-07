<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * CompareSessionManager
 *
 * Source unique de vérité pour la liste de comparaison pendant une session.
 * $_SESSION est initialisé par PrestaShop avant tout dispatch — ne jamais
 * appeler session_start() ici.
 *
 * Au premier accès, on charge les données depuis le cookie PS pour assurer
 * la persistance entre sessions (ex: retour après fermeture de navigateur).
 */
class CompareSessionManager
{
    private const SESSION_KEY    = 'technova_compare_products';
    private const SESSION_SYNCED = 'technova_compare_synced';

    /**
     * Initialise la session depuis le cookie si ce n'est pas déjà fait
     * pendant cette requête.
     */
    public function bootFromCookie(CompareCookieManager $cookieManager): void
    {
        // Only sync once per request to avoid overwriting AJAX changes
        if (!empty($_SESSION[self::SESSION_SYNCED])) {
            return;
        }
        $_SESSION[self::SESSION_SYNCED] = true;

        $cookieProducts  = $cookieManager->getProducts();
        $sessionProducts = $this->getProducts();

        if (!empty($cookieProducts)) {
            $merged = array_values(array_unique(array_merge($sessionProducts, $cookieProducts)));
            $_SESSION[self::SESSION_KEY] = $merged;
        }
    }

    public function getProducts(): array
    {
        return isset($_SESSION[self::SESSION_KEY]) && is_array($_SESSION[self::SESSION_KEY])
            ? array_values(array_map('intval', $_SESSION[self::SESSION_KEY]))
            : [];
    }

    public function addProduct(int $idProduct): bool
    {
        $products = $this->getProducts();

        if (in_array($idProduct, $products, true)) {
            return false;
        }

        $products[] = $idProduct;
        $_SESSION[self::SESSION_KEY] = $products;
        return true;
    }

    public function removeProduct(int $idProduct): bool
    {
        $products = $this->getProducts();
        $key      = array_search($idProduct, $products, true);

        if ($key === false) {
            return false;
        }

        unset($products[$key]);
        $_SESSION[self::SESSION_KEY] = array_values($products);
        return true;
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
        $_SESSION[self::SESSION_KEY] = [];
        $_SESSION[self::SESSION_SYNCED] = false; // allow re-sync after clear
        return true;
    }
}
