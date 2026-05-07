/**
 * Technova Compare - AJAX Utilities
 */

class TechnovaAjax {
    /**
     * Constructor
     */
    constructor(modulePath = '/modules/technova_compare') {
        this.modulePath = modulePath;
        this.baseUrl = modulePath + '/ajax.php';
        this.timeout = 10000;
    }

    /**
     * Send AJAX request
     */
    send(action, data = {}) {
        const formData = new FormData();
        formData.append('action', action);

        // Add CSRF token if available
        const token = document.querySelector('[data-token]')?.dataset.token;
        if (token) {
            formData.append('token', token);
        }

        // Add additional data
        Object.keys(data).forEach(key => {
            formData.append(key, data[key]);
        });

        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();

            xhr.addEventListener('load', () => {
                try {
                    const response = JSON.parse(xhr.responseText);
                    resolve(response);
                } catch (e) {
                    reject(new Error('Invalid JSON response'));
                }
            });

            xhr.addEventListener('error', () => {
                reject(new Error('Network error'));
            });

            xhr.addEventListener('timeout', () => {
                reject(new Error('Request timeout'));
            });

            xhr.open('POST', this.baseUrl, true);
            xhr.timeout = this.timeout;
            xhr.send(formData);
        });
    }

    /**
     * Add product to comparison
     */
    async addProduct(idProduct, token) {
        try {
            const response = await this.send('add', {
                id_product: idProduct,
                token: token,
            });
            return response;
        } catch (error) {
            console.error('Add product error:', error);
            throw error;
        }
    }

    /**
     * Remove product from comparison
     */
    async removeProduct(idProduct, token) {
        try {
            const response = await this.send('remove', {
                id_product: idProduct,
                token: token,
            });
            return response;
        } catch (error) {
            console.error('Remove product error:', error);
            throw error;
        }
    }

    /**
     * Get comparison list
     */
    async getList() {
        try {
            const response = await this.send('get_list', {});
            return response;
        } catch (error) {
            console.error('Get list error:', error);
            throw error;
        }
    }

    /**
     * Clear all products
     */
    async clearAll(token) {
        try {
            const response = await this.send('clear', {
                token: token,
            });
            return response;
        } catch (error) {
            console.error('Clear all error:', error);
            throw error;
        }
    }

    /**
     * Handle error
     */
    static handleError(error) {
        console.error('AJAX Error:', error);

        let message = 'An error occurred';
        if (error.message) {
            message = error.message;
        }

        return {
            success: false,
            message: message,
        };
    }

    /**
     * Show loading state
     */
    static showLoading(element) {
        if (element) {
            element.disabled = true;
            element.classList.add('loading');
            element.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Loading...';
        }
    }

    /**
     * Hide loading state
     */
    static hideLoading(element, originalHtml) {
        if (element) {
            element.disabled = false;
            element.classList.remove('loading');
            if (originalHtml) {
                element.innerHTML = originalHtml;
            }
        }
    }

    /**
     * Validate CSRF token
     */
    static validateToken(token) {
        return token && token.length > 0;
    }

    /**
     * Encode URL parameters
     */
    static encodeParams(data) {
        return Object.keys(data)
            .map(key => `${encodeURIComponent(key)}=${encodeURIComponent(data[key])}`)
            .join('&');
    }

    /**
     * Parse response
     */
    static parseResponse(response) {
        try {
            if (typeof response === 'string') {
                return JSON.parse(response);
            }
            return response;
        } catch (e) {
            console.error('Parse response error:', e);
            return { success: false, message: 'Invalid response' };
        }
    }
}

/**
 * Debounce utility
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle utility
 */
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

/**
 * Local storage helper
 */
class StorageHelper {
    /**
     * Get item from local storage
     */
    static getItem(key, defaultValue = null) {
        try {
            const item = localStorage.getItem(key);
            return item ? JSON.parse(item) : defaultValue;
        } catch (e) {
            console.error('Storage get error:', e);
            return defaultValue;
        }
    }

    /**
     * Set item in local storage
     */
    static setItem(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (e) {
            console.error('Storage set error:', e);
            return false;
        }
    }

    /**
     * Remove item from local storage
     */
    static removeItem(key) {
        try {
            localStorage.removeItem(key);
            return true;
        } catch (e) {
            console.error('Storage remove error:', e);
            return false;
        }
    }

    /**
     * Clear all items
     */
    static clear() {
        try {
            localStorage.clear();
            return true;
        } catch (e) {
            console.error('Storage clear error:', e);
            return false;
        }
    }
}

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { TechnovaAjax, debounce, throttle, StorageHelper };
}
