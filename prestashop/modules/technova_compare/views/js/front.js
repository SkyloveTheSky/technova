/**
 * Technova Compare - Front-end Script
 */

class TechnovaCompare {
    constructor(config = {}) {
        this.config      = config;
        this.apiUrl      = config.ajaxUrl   || '';
        this.compareUrl  = config.compareUrl || '';
        this.token       = config.token      || '';
        this.compareProducts = [];
        this.maxProducts = parseInt(config.maxProducts || 4, 10);
        this.init();
    }

    init() {
        this.attachEventListeners();
        this.loadComparisonList();
    }

    attachEventListeners() {
        document.addEventListener('click', (e) => {
            if (e.target.closest('.technova-add-compare'))        this.handleAddToCompare(e);
            if (e.target.closest('.technova-remove-compare'))     this.handleRemoveFromCompare(e);
            if (e.target.closest('.technova-clear-all'))          this.handleClearAll(e);
            if (e.target.closest('.floating-bar-toggle'))         this.toggleFloatingBar();
            if (e.target.closest('.floating-bar-product-item .product-remove')) this.handleRemoveFromFloatingBar(e);
            if (e.target.closest('.technova-floating-bar-clear')) this.handleClearAll(e);
        });
    }

    handleAddToCompare(e) {
        const button    = e.target.closest('.technova-add-compare');
        const idProduct = parseInt(button.dataset.idProduct, 10);

        if (this.compareProducts.length >= this.maxProducts) {
            this.showNotification('Maximum products limit reached', 'warning');
            return;
        }

        this.request({ action: 'add', id_product: idProduct })
            .then(data => {
                if (data.success) {
                    this.compareProducts = data.products || this.compareProducts;
                    button.classList.add('added');
                    button.disabled = true;
                    this.renderFloatingBar(data.products);
                    this.updateAddButtons();
                    this.showNotification(data.message, 'success');
                } else {
                    this.showNotification(data.message, 'danger');
                }
            })
            .catch(err => {
                console.error('Add error:', err);
                this.showNotification('An error occurred', 'danger');
            });
    }

    handleRemoveFromCompare(e) {
        const button    = e.target.closest('.technova-remove-compare');
        const idProduct = parseInt(button.dataset.idProduct, 10);

        this.request({ action: 'remove', id_product: idProduct })
            .then(data => {
                if (data.success) {
                    this.compareProducts = data.products || [];
                    // Remove the table row on the compare page
                    const row = button.closest('tr');
                    if (row) row.remove();
                    this.renderFloatingBar(data.products);
                    this.updateAddButtons();
                    this.showNotification(data.message, 'success');
                } else {
                    this.showNotification(data.message, 'danger');
                }
            })
            .catch(err => {
                console.error('Remove error:', err);
                this.showNotification('An error occurred', 'danger');
            });
    }

    handleClearAll(e) {
        if (!confirm('Are you sure you want to clear all products from comparison?')) return;

        this.request({ action: 'clear' })
            .then(data => {
                if (data.success) {
                    this.compareProducts = [];
                    this.renderFloatingBar([]);
                    this.updateAddButtons();
                    window.location.reload();
                } else {
                    this.showNotification(data.message, 'danger');
                }
            })
            .catch(err => {
                console.error('Clear error:', err);
                this.showNotification('An error occurred', 'danger');
            });
    }

    /**
     * On page load: fetch current product list then render floating bar.
     */
    loadComparisonList() {
        if (!this.apiUrl) return;

        this.request({ action: 'get_list' })
            .then(data => {
                if (data.success) {
                    this.compareProducts = data.products || [];
                    this.maxProducts     = parseInt(data.max_products || this.maxProducts, 10);
                    this.updateAddButtons();

                    if (this.compareProducts.length > 0) {
                        this.fetchAndRenderFloatingBar();
                    } else {
                        this.renderFloatingBar([]);
                    }
                }
            })
            .catch(err => console.error('get_list error:', err));
    }

    /**
     * Fetch full product data (name+image) then render floating bar.
     * Only called when there are products to show.
     */
    fetchAndRenderFloatingBar() {
        this.request({ action: 'get_products' })
            .then(data => {
                if (data.success && Array.isArray(data.products)) {
                    this.renderFloatingBar(data.products);
                }
            })
            .catch(() => {});
    }

    /**
     * Render floating bar content.
     * @param {Array} products  Array of product objects (from get_products) OR IDs (from add/remove).
     */
    renderFloatingBar(products) {
        const bar = document.querySelector('.technova-floating-bar');
        if (!bar) return;

        const container = bar.querySelector('#floating-bar-products');
        const counter   = bar.querySelector('#compare-count');

        if (counter) counter.textContent = this.compareProducts.length;
        if (!container) return;

        container.innerHTML = '';

        if (!products || products.length === 0) {
            container.innerHTML = '<p style="text-align:center;color:#999;">No products</p>';
            return;
        }

        // products may be full objects (get_products) or plain IDs (get_list)
        products.forEach(p => {
            if (typeof p === 'object' && p !== null) {
                const item    = document.createElement('div');
                item.className = 'floating-bar-product-item';
                const imgHtml  = p.image_url ? `<img class="product-thumb" src="${p.image_url}" alt="" />` : '';
                item.innerHTML = `
                    ${imgHtml}
                    <a class="product-name" href="${p.link}">${p.name}</a>
                    <button class="product-remove" type="button" data-id-product="${p.id_product}">×</button>
                `;
                container.appendChild(item);
            }
        });

        bar.classList.add('active');
    }

    updateAddButtons() {
        document.querySelectorAll('.technova-add-compare').forEach(button => {
            const id = parseInt(button.dataset.idProduct, 10);
            if (this.compareProducts.includes(id)) {
                button.classList.add('added');
                button.disabled = true;
            } else {
                button.classList.remove('added');
                button.disabled = false;
            }
        });
    }

    toggleFloatingBar() {
        const bar = document.querySelector('.technova-floating-bar');
        if (bar) bar.classList.toggle('active');
    }

    handleRemoveFromFloatingBar(e) {
        const btn       = e.target.closest('.product-remove');
        const idProduct = parseInt(btn.dataset.idProduct, 10);

        this.request({ action: 'remove', id_product: idProduct })
            .then(data => {
                if (data.success) {
                    this.compareProducts = data.products || [];
                    this.updateAddButtons();
                    this.fetchAndRenderFloatingBar();
                    this.showNotification(data.message, 'success');
                }
            })
            .catch(err => console.error('FloatingBar remove error:', err));
    }

    showNotification(message, type = 'info') {
        const alert         = document.createElement('div');
        alert.className     = `alert alert-${type}`;
        alert.textContent   = message;
        Object.assign(alert.style, {
            position: 'fixed', top: '20px', right: '20px',
            zIndex: '9999', maxWidth: '300px', padding: '15px',
            borderRadius: '4px', boxShadow: '0 2px 8px rgba(0,0,0,0.2)',
        });
        document.body.appendChild(alert);
        setTimeout(() => alert.remove(), 3000);
    }

    /**
     * Single fetch helper - always includes the CSRF token.
     */
    request(params) {
        const body = new URLSearchParams({ token: this.token, ...params }).toString();

        return fetch(this.apiUrl, {
            method:  'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body,
        }).then(response => {
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            return response.text();
        }).then(text => {
            const trimmed = text.trim();
            if (!trimmed) throw new Error('Empty response from server');
            try {
                return JSON.parse(trimmed);
            } catch {
                console.error('Non-JSON response:', trimmed.substring(0, 200));
                throw new Error('Invalid JSON response from server');
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const cfg = window.technovaCompareConfig || {};
    window.technovaCompare = new TechnovaCompare(cfg);
});
