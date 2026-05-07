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
    /**
     * @var int
     */
    private int $idProduct;

    /** @var int */
    private int $idLang;

    /**
     * @var Product|null
     */
    private ?Product $product = null;

    /**
     * @var array
     */
    private array $features = [];

    /**
     * CompareProduct constructor
     */
    /**
     * @param int $idProduct Product ID
     * @param int $idLang    Language ID
     */
    public function __construct(int $idProduct, int $idLang)
    {
        $this->idProduct = $idProduct;
        $this->idLang = $idLang;
        $this->loadProduct();
    }

    /**
     * Load product data from PrestaShop
     */
    private function loadProduct(): void
    {
        $this->product = new Product($this->idProduct, false, $this->idLang);
        if (!$this->product->id) {
            throw new Exception("Product {$this->idProduct} not found");
        }
    }

    /**
     * Get product ID
     */
    public function getIdProduct(): int
    {
        return $this->idProduct;
    }

    /**
     * Get PrestaShop product object
     */
    public function getProduct(): ?Product
    {
        return $this->product;
    }

    /**
     * Get product name
     */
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

    /**
     * Get product link
     */
    public function getLink(): string
    {
        $link = new Link();
        return $link->getProductLink($this->product);
    }

    /**
     * Get product image URL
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

        $link = new Link();
        return (string) $link->getImageLink($linkRewrite, (int) $cover['id_image'], ImageType::getFormattedName('home'));
    }

    /**
     * Get product price
     */
    public function getPrice(): float
    {
        return (float) $this->product->price;
    }

    /**
     * Get product features array
     */
    public function getFeatures(): array
    {
        return $this->features;
    }

    /**
     * Set product features
     */
    public function setFeatures(array $features): self
    {
        $this->features = $features;
        return $this;
    }

    /**
     * Get category ID
     */
    public function getIdCategory(): int
    {
        return (int) $this->product->id_category_default;
    }

    /**
     * Check if product is active
     */
    public function isActive(): bool
    {
        return (bool) $this->product->active;
    }

    /**
     * Serialize product for JSON response
     */
    public function toArray(): array
    {
        return [
            'id_product' => $this->idProduct,
            'name' => $this->getName(),
            'link' => $this->getLink(),
            'image_url' => $this->getImageUrl(),
            'price' => $this->getPrice(),
            'id_category' => $this->getIdCategory(),
            'features' => $this->features,
        ];
    }
}
