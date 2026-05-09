<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Class CompareProduct
 * Represents a product in the comparison list
 */
class CompareProduct
{
    /** @var int */
    private int $idProduct;

    /** @var int */
    private int $idLang;

    /** @var Product|null */
    private ?Product $product = null;

    /** @var array */
    private array $features = [];

    /**
     * @param int $idProduct Product ID
     * @param int $idLang    Language ID
     */
    public function __construct(int $idProduct, int $idLang)
    {
        $this->idProduct = $idProduct;
        $this->idLang    = $idLang;
        $this->loadProduct();
    }

    private function loadProduct(): void
    {
        $this->product = new Product($this->idProduct, false, $this->idLang);
        if (!$this->product->id) {
            throw new Exception("Product {$this->idProduct} not found");
        }
    }

    public function getIdProduct(): int
    {
        return $this->idProduct;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    public function getName(): string
    {
        if (!$this->product) {
            return '';
        }
        if (is_array($this->product->name)) {
            return (string) ($this->product->name[$this->idLang] ?? reset($this->product->name) ?: '');
        }
        return (string) ($this->product->name ?? '');
    }

    public function getLink(): string
    {
        $link = new Link();
        return $link->getProductLink($this->product);
    }

    /**
     * Get product image URL — always returns a full URL with http(s)://.
     * Link::getImageLink() can return a schemeless URL like "localhost:8080/99-..."
     * which browsers reject with ERR_UNKNOWN_URL_SCHEME.
     */
    public function getImageUrl(): string
    {
        if (!$this->product) {
            return '';
        }

    $cover = Product::getCover($this->idProduct);
    if (empty($cover['id_image'])) {
        return '';
    }

    $linkRewrite = is_array($this->product->link_rewrite)
        ? (string) ($this->product->link_rewrite[$this->idLang] ?? reset($this->product->link_rewrite) ?: '')
        : (string) $this->product->link_rewrite;

    $link     = new Link();
    $imageUrl = (string) $link->getImageLink(
        $linkRewrite,
        (int) $cover['id_image'],
        ImageType::getFormattedName('large')
    );

    // getImageLink() retourne parfois "localhost:8080/129-large_default/..."
    // sans protocole — on reconstruit l'URL proprement depuis la base URL du shop
    if ($imageUrl !== '' && !str_starts_with($imageUrl, 'http://') && !str_starts_with($imageUrl, 'https://')) {
        // Supprime le host:port éventuel en début ("localhost:8080/...")
        $imageUrl = preg_replace('#^[a-zA-Z0-9._-]+(:\d+)?/#', '/', $imageUrl);
        $baseUrl  = rtrim(Context::getContext()->shop->getBaseURL(true), '/');
        $imageUrl = $baseUrl . '/' . ltrim($imageUrl, '/');
    }

        return $imageUrl;
    }

    public function getPrice(): float
    {
        return (float) $this->product->price;
    }

    public function getFeatures(): array
    {
        return $this->features;
    }

    public function setFeatures(array $features): self
    {
        $this->features = $features;
        return $this;
    }

    public function getIdCategory(): int
    {
        return (int) $this->product->id_category_default;
    }

    public function isActive(): bool
    {
        return (bool) $this->product->active;
    }

    public function toArray(): array
    {
        return [
            'id_product'     => (string) $this->idProduct,
            'id_product_int' => $this->idProduct,
            'name'           => $this->getName(),
            'link'           => $this->getLink(),
            'image_url'      => $this->getImageUrl(),
            'price'          => $this->getPrice(),
            'id_category'    => $this->getIdCategory(),
            'features'       => $this->features,
        ];
    }
}