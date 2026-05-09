/**
 * Technova Compare - Front-end Script
 * Modal-based comparison — no dedicated page needed.
 */

class TechnovaCompare {
    constructor(config = {}) {
        this.config          = config;
        this.apiUrl          = config.ajaxUrl    || '';
        this.token           = config.token       || '';
        this.compareProducts = [];
        this.maxProducts     = parseInt(config.maxProducts || 4, 10);
        this.selectMode      = false;
        this.init();
    }

    init() {
        this.attachEventListeners();
        this.loadComparisonList();
    }

    attachEventListeners() {
        document.addEventListener('click', (e) => {
            if (e.target.closest('.technova-add-compare'))                      this.handleAddToCompare(e);
            if (e.target.closest('.floating-bar-product-item .product-remove')) this.handleRemoveFromFloatingBar(e);
            if (e.target.closest('.technova-floating-bar-clear'))               this.handleClearAll(e);
            if (e.target.closest('.floating-bar-toggle'))                       this.toggleFloatingBar();
            if (e.target.closest('#technova-open-modal'))                       this.openModal();
            if (e.target.closest('#technova-close-modal'))                      this.closeModal();
            if (e.target.closest('#technova-compare-modal') &&
                e.target.id === 'technova-compare-modal')                       this.closeModal();
            if (e.target.closest('.technova-modal-remove'))                     this.handleModalRemove(e);
            if (e.target.closest('#technova-select-mode'))                      this.toggleSelectMode();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeModal();
                if (this.selectMode) this.toggleSelectMode();
            }
        });
    }

    // =========================================================================
    // SELECT MODE
    // =========================================================================

    toggleSelectMode() {
    const btn = document.getElementById('technova-select-mode');
    this.selectMode = !this.selectMode;

    if (this.selectMode) {
        document.body.classList.add('select-mode');
        if (btn) {
            btn.innerHTML = '<i class="fa fa-check"></i> Terminer';
            btn.classList.add('active');
        }
        // Position each button as overlay on its parent miniature
        document.querySelectorAll('.technova-add-compare').forEach(button => {
            const parent = button.closest('article') 
                || button.closest('.product-miniature')
                || button.closest('.js-product')
                || button.parentElement;
            parent.style.position = 'relative';
            button.style.position = 'absolute';
            button.style.top      = '8px';
            button.style.right    = '8px';
            button.style.zIndex   = '10';
        });
    } else {
        document.body.classList.remove('select-mode');
        if (btn) {
            btn.innerHTML = '<i class="fa fa-hand-pointer-o"></i> Sélectionner';
            btn.classList.remove('active');
        }
        // Reset positioning
        document.querySelectorAll('.technova-add-compare').forEach(button => {
            button.style.position = '';
            button.style.top      = '';
            button.style.right    = '';
            button.style.zIndex   = '';
        });
    }
}
    // =========================================================================
    // ADD / REMOVE / CLEAR
    // =========================================================================

    handleAddToCompare(e) {
        const button    = e.target.closest('.technova-add-compare');
        const idProduct = parseInt(button.dataset.idProduct, 10);

        if (this.compareProducts.length >= this.maxProducts) {
            this.showNotification(`Maximum ${this.maxProducts} products allowed`, 'warning');
            return;
        }

        this.request({ action: 'add', id_product: idProduct })
            .then(data => {
                if (data.success) {
                    this.compareProducts = data.products || this.compareProducts;
                    button.classList.add('added');
                    button.disabled = true;
                    this.fetchAndRenderFloatingBar();
                    this.showNotification('Product added to comparison', 'success');
                } else {
                    this.showNotification(data.message, 'danger');
                }
            })
            .catch(() => this.showNotification('An error occurred', 'danger'));
    }

    handleRemoveFromFloatingBar(e) {
        const btn       = e.target.closest('.product-remove');
        const idProduct = parseInt(btn.dataset.idProduct, 10);
        this.removeProduct(idProduct);
    }

    handleModalRemove(e) {
        const btn       = e.target.closest('.technova-modal-remove');
        const idProduct = parseInt(btn.dataset.idProduct, 10);
        this.removeProduct(idProduct, true);
    }

    removeProduct(idProduct, refreshModal = false) {
        this.request({ action: 'remove', id_product: idProduct })
            .then(data => {
                if (data.success) {
                    this.compareProducts = data.products || [];
                    this.updateAddButtons();
                    this.fetchAndRenderFloatingBar();
                    if (refreshModal && this.isModalOpen()) {
                        this.loadModalContent();
                    }
                    this.showNotification('Product removed', 'success');
                }
            })
            .catch(() => this.showNotification('An error occurred', 'danger'));
    }

    handleClearAll(e) {
        if (!confirm('Clear all products from comparison?')) return;

        this.request({ action: 'clear' })
            .then(data => {
                if (data.success) {
                    this.compareProducts = [];
                    this.renderFloatingBar([]);
                    this.updateAddButtons();
                    if (this.isModalOpen()) this.closeModal();
                    this.showNotification('Comparison cleared', 'success');
                }
            })
            .catch(() => this.showNotification('An error occurred', 'danger'));
    }

    // =========================================================================
    // MODAL
    // =========================================================================

    openModal() {
        if (this.compareProducts.length === 0) {
            this.showNotification('No products to compare', 'warning');
            return;
        }
        const modal = document.getElementById('technova-compare-modal');
        if (!modal) return;
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        this.loadModalContent();
    }

    closeModal() {
        const modal = document.getElementById('technova-compare-modal');
        if (!modal) return;
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }

    isModalOpen() {
        const modal = document.getElementById('technova-compare-modal');
        return modal && modal.style.display !== 'none';
    }

    loadModalContent() {
        const body = document.getElementById('technova-modal-body');
        if (!body) return;

        body.innerHTML = '<div class="technova-modal-loading"><i class="fa fa-spinner fa-spin"></i> Loading...</div>';

        this.request({ action: 'get_products' })
            .then(data => {
                if (data.success && Array.isArray(data.products)) {
                    this.renderModalTable(data.products, body);
                } else {
                    body.innerHTML = '<p class="text-center text-muted">No products to compare.</p>';
                }
            })
            .catch(() => {
                body.innerHTML = '<p class="text-center text-danger">Error loading comparison.</p>';
            });
    }

    renderModalTable(products, container) {
        if (!products || products.length === 0) {
            container.innerHTML = '<p class="text-center text-muted">No products to compare.</p>';
            return;
        }

        const featureNames = [];
        const featureMap   = {};

        products.forEach(p => {
            if (!p.features) return;
            Object.keys(p.features).forEach(fName => {
                if (!featureMap[fName]) {
                    featureMap[fName] = true;
                    featureNames.push(fName);
                }
            });
        });

        let html = '<div class="technova-modal-table-wrapper"><table class="technova-compare-table">';

        html += '<thead><tr><th class="feature-col"></th>';
        products.forEach(p => {
            const img   = p.image_url ? `<img src="${p.image_url}" alt="" />` : '';
            const price = p.price ? `<span class="price">${parseFloat(p.price).toFixed(2)} €</span>` : '';
            html += `
                <th class="product-col">
                    ${img}
                    <a href="${p.link}" class="product-name">${p.name}</a>
                    ${price}
                    <button class="technova-modal-remove btn btn-xs btn-danger" data-id-product="${p.id_product}">
                        <i class="fa fa-times"></i> Remove
                    </button>
                </th>`;
        });
        html += '</tr></thead><tbody>';

        if (featureNames.length > 0) {
            featureNames.forEach(fName => {
                const values = products.map(p => (p.features && p.features[fName]) ? p.features[fName] : '—');
                const unique  = [...new Set(values.filter(v => v !== '—'))];
                const isDiff  = unique.length > 1;

                html += `<tr class="${isDiff ? 'is-different' : ''}">`;
                html += `<td class="feature-name"><strong>${fName}</strong>${isDiff ? ' <span class="diff-badge">≠</span>' : ''}</td>`;
                values.forEach(val => {
                    html += `<td class="feature-value ${isDiff ? 'highlight' : ''}">${val}</td>`;
                });
                html += '</tr>';
            });
        } else {
            html += `<tr><td colspan="${products.length + 1}" class="text-center text-muted">No features to compare for these products.</td></tr>`;
        }

        html += '</tbody></table></div>';
        html += `
            <div class="technova-modal-actions">
                <button class="btn btn-warning technova-floating-bar-clear">
                    <i class="fa fa-trash"></i> Clear All
                </button>
            </div>`;

        container.innerHTML = html;
    }

    // =========================================================================
    // FLOATING BAR
    // =========================================================================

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

    fetchAndRenderFloatingBar() {
        if (this.compareProducts.length === 0) {
            this.renderFloatingBar([]);
            return;
        }
        this.request({ action: 'get_products' })
            .then(data => {
                if (data.success && Array.isArray(data.products)) {
                    this.compareProducts = data.products.map(p => p.id_product);
                    this.renderFloatingBar(data.products);
                }
            })
            .catch(() => {});
    }

    renderFloatingBar(products) {
        const bar     = document.querySelector('.technova-floating-bar');
        if (!bar) return;

        const container = bar.querySelector('#floating-bar-products');
        const counter   = bar.querySelector('#compare-count');
        const openBtn   = bar.querySelector('#technova-open-modal');

        if (counter) counter.textContent = products.length;
        if (openBtn) openBtn.disabled = products.length === 0;

        if (!container) return;
        container.innerHTML = '';

        if (!products || products.length === 0) {
            container.innerHTML = '<p class="no-products-msg">No products selected</p>';
            return;
        }

        products.forEach(p => {
            if (typeof p !== 'object' || !p) return;
            const item    = document.createElement('div');
            item.className = 'floating-bar-product-item';
            const imgHtml = p.image_url ? `<img class="product-thumb" src="${p.image_url}" alt="" />` : '';
            item.innerHTML = `
                ${imgHtml}
                <a class="product-name" href="${p.link}">${p.name}</a>
                <button class="product-remove" type="button" data-id-product="${p.id_product}" title="Remove">&times;</button>
            `;
            container.appendChild(item);
        });

        bar.classList.add('active');
    }

    updateAddButtons() {
        const ids = Array.isArray(this.compareProducts)
            ? this.compareProducts.map(p => typeof p === 'object' ? p.id_product : p)
            : [];

        document.querySelectorAll('.technova-add-compare').forEach(button => {
            const id = parseInt(button.dataset.idProduct, 10);
            if (ids.includes(id)) {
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

    // =========================================================================
    // HELPERS
    // =========================================================================

    showNotification(message, type = 'info') {
        const alert       = document.createElement('div');
        alert.className   = `alert alert-${type} technova-notification`;
        alert.textContent = message;
        Object.assign(alert.style, {
            position: 'fixed', top: '20px', right: '20px',
            zIndex: '99999', maxWidth: '320px', padding: '12px 16px',
            borderRadius: '6px', boxShadow: '0 4px 12px rgba(0,0,0,0.15)',
        });
        document.body.appendChild(alert);
        setTimeout(() => alert.remove(), 3000);
    }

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
                throw new Error('Invalid JSON response');
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const cfg = window.technovaCompareConfig || {};
    window.technovaCompare = new TechnovaCompare(cfg);
});