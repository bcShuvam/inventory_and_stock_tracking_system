// Global App Functions
class App {
    static showLoading() {
        document.getElementById('loading').classList.remove('hidden');
    }

    static hideLoading() {
        document.getElementById('loading').classList.add('hidden');
    }

    static showAlert(message, type = 'success') {
        const alertContainer = document.getElementById('alert-container');
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type}`;
        alertDiv.textContent = message;
        
        alertContainer.appendChild(alertDiv);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.parentNode.removeChild(alertDiv);
            }
        }, 5000);
        
        // Add click to dismiss
        alertDiv.addEventListener('click', () => {
            if (alertDiv.parentNode) {
                alertDiv.parentNode.removeChild(alertDiv);
            }
        });
    }

    static makeRequest(url, options = {}) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            const method = options.method || 'GET';
            
            xhr.open(method, url, true);
            
            // Set headers
            if (options.headers) {
                Object.keys(options.headers).forEach(key => {
                    xhr.setRequestHeader(key, options.headers[key]);
                });
            }
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            resolve(response);
                        } catch (e) {
                            resolve(xhr.responseText);
                        }
                    } else {
                        reject(new Error(`HTTP ${xhr.status}: ${xhr.statusText}`));
                    }
                }
            };
            
            xhr.onerror = function() {
                reject(new Error('Network error'));
            };
            
            // Send data
            if (options.body) {
                if (options.body instanceof FormData) {
                    xhr.send(options.body);
                } else {
                    xhr.setRequestHeader('Content-Type', 'application/json');
                    xhr.send(JSON.stringify(options.body));
                }
            } else {
                xhr.send();
            }
        });
    }

    static validateForm(formElement) {
        const errors = {};
        const formData = new FormData(formElement);
        
        // Clear previous errors
        formElement.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
        });
        
        // Basic validation rules
        const rules = {
            username: {
                required: true,
                message: 'Username is required'
            },
            email: {
                required: true,
                pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                message: 'Please enter a valid email address'
            },
            password: {
                required: true,
                minLength: 6,
                message: 'Password must be at least 6 characters long'
            },
            confirm_password: {
                required: true,
                match: 'password',
                message: 'Passwords do not match'
            },
            name: {
                required: true,
                message: 'Name is required'
            },
            sku: {
                required: true,
                message: 'SKU is required'
            },
            price: {
                required: true,
                min: 0.01,
                message: 'Price must be greater than 0'
            },
            quantity: {
                required: true,
                min: 0,
                message: 'Quantity must be 0 or greater'
            },
            supplier_id: {
                required: true,
                message: 'Please select a supplier'
            },
            category_id: {
                required: true,
                message: 'Please select a category'
            }
        };
        
        // Validate each field
        for (const [fieldName, rule] of Object.entries(rules)) {
            const field = formElement.querySelector(`[name="${fieldName}"]`);
            if (!field) continue;
            
            const value = formData.get(fieldName);
            const errorElement = formElement.querySelector(`#${fieldName}-error`);
            
            // Required validation
            if (rule.required && (!value || value.trim() === '')) {
                errors[fieldName] = rule.message || `${fieldName} is required`;
                if (errorElement) errorElement.textContent = errors[fieldName];
                continue;
            }
            
            if (!value) continue;
            
            // Pattern validation
            if (rule.pattern && !rule.pattern.test(value)) {
                errors[fieldName] = rule.message;
                if (errorElement) errorElement.textContent = errors[fieldName];
                continue;
            }
            
            // Min length validation
            if (rule.minLength && value.length < rule.minLength) {
                errors[fieldName] = rule.message;
                if (errorElement) errorElement.textContent = errors[fieldName];
                continue;
            }
            
            // Min value validation
            if (rule.min !== undefined && parseFloat(value) < rule.min) {
                errors[fieldName] = rule.message;
                if (errorElement) errorElement.textContent = errors[fieldName];
                continue;
            }
            
            // Match validation
            if (rule.match) {
                const matchValue = formData.get(rule.match);
                if (value !== matchValue) {
                    errors[fieldName] = rule.message;
                    if (errorElement) errorElement.textContent = errors[fieldName];
                    continue;
                }
            }
        }
        
        return Object.keys(errors).length === 0;
    }

    static setupFileUpload(inputElement, previewElement) {
        inputElement.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) {
                previewElement.innerHTML = '';
                return;
            }
            
            // Validate file type
            if (!file.type.startsWith('image/')) {
                App.showAlert('Please select an image file', 'error');
                inputElement.value = '';
                return;
            }
            
            // Validate file size (5MB max)
            if (file.size > 5 * 1024 * 1024) {
                App.showAlert('File size must be less than 5MB', 'error');
                inputElement.value = '';
                return;
            }
            
            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                previewElement.innerHTML = `
                    <img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 4px;">
                    <p>Selected: ${file.name}</p>
                `;
            };
            reader.readAsDataURL(file);
        });
    }

    static formatCurrency(amount) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD'
        }).format(amount);
    }

    static formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    static debounce(func, wait) {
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
}

// Global delete functions
function deleteProduct(id) {
    if (!confirm('Are you sure you want to delete this product?')) {
        return;
    }
    
    App.showLoading();
    
    // Get CSRF token from meta tag or hidden input
    let csrfToken = '';
    const metaToken = document.querySelector('meta[name="csrf-token"]');
    const inputToken = document.querySelector('input[name="csrf_token"]');
    
    if (metaToken) {
        csrfToken = metaToken.getAttribute('content');
    } else if (inputToken) {
        csrfToken = inputToken.value;
    } else {
        // Generate a new token via AJAX if none found
        App.makeRequest(AppConfig.url('csrf/token'))
        .then(response => {
            if (response.token) {
                performDelete(id, response.token);
            } else {
                App.hideLoading();
                App.showAlert('Unable to get security token. Please refresh the page.', 'error');
            }
        })
        .catch(error => {
            App.hideLoading();
            App.showAlert('Security token error. Please refresh the page.', 'error');
        });
        return;
    }
    
    performDelete(id, csrfToken);
}

function performDelete(id, csrfToken) {
    const formData = new FormData();
    formData.append('id', id);
    formData.append('csrf_token', csrfToken);
    
    App.makeRequest(AppConfig.url('products/delete'), {
        method: 'POST',
        body: formData
    })
    .then(response => {
        App.hideLoading();
        if (response.success) {
            App.showAlert(response.message, 'success');
            // Reload page or remove element
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            App.showAlert(response.message, 'error');
        }
    })
    .catch(error => {
        App.hideLoading();
        App.showAlert('An error occurred while deleting the product', 'error');
        console.error('Error:', error);
    });
}

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Setup form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!App.validateForm(form)) {
                e.preventDefault();
            }
        });
    });
});

// Mobile menu functionality
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileMenuBtn && navMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenuBtn.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
        
        // Close menu when clicking on a link
        const navLinks = navMenu.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenuBtn.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!mobileMenuBtn.contains(e.target) && !navMenu.contains(e.target)) {
                mobileMenuBtn.classList.remove('active');
                navMenu.classList.remove('active');
            }
        });
    }
});