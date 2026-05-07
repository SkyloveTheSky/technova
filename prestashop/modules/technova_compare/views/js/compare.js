/**
 * Technova Compare - Comparison Page Script
 *
 * Keeps the comparison page interactive (remove / clear).
 */
document.addEventListener('DOMContentLoaded', () => {
    const cfg = window.technovaCompareConfig || {};
    const ajaxUrl = cfg.ajaxUrl;
    const token = cfg.token;

    if (!ajaxUrl || !token) {
        return;
    }

    const post = (data) => fetch(ajaxUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: Object.keys(data).map(k => `${encodeURIComponent(k)}=${encodeURIComponent(data[k])}`).join('&'),
    }).then(r => r.json());

    document.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('.technova-remove-compare');
        if (removeBtn) {
            e.preventDefault();
            const idProduct = parseInt(removeBtn.dataset.idProduct, 10);
            if (!idProduct) {
                return;
            }
            if (!confirm('Remove this product from comparison?')) {
                return;
            }

            post({ action: 'remove', id_product: idProduct, token: token })
                .then(() => window.location.reload())
                .catch(() => window.location.reload());
            return;
        }

        const clearBtn = e.target.closest('.technova-clear-all');
        if (clearBtn) {
            e.preventDefault();
            if (!confirm('Clear all products from comparison?')) {
                return;
            }
            post({ action: 'clear', token: token })
                .then(() => window.location.reload())
                .catch(() => window.location.reload());
        }
    });
});
