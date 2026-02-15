// Product Form JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const productForm = document.getElementById('product-form');
    
    if (productForm) {
        productForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!App.validateForm(productForm)) {
                return;
            }
            
            App.showLoading();
            
            const formData = new FormData(productForm);
            const isEdit = productForm.getAttribute('data-mode') === 'edit';
            const route = isEdit ? 'products/update' : 'products/store';
            
            App.makeRequest(AppConfig.url(route), {
                method: 'POST',
                body: formData
            })
            .then(response => {
                App.hideLoading();
                if (response.success) {
                    App.showAlert(response.message, 'success');
                    setTimeout(() => {
                        window.location.href = AppConfig.url('products');
                    }, 1500);
                } else {
                    App.showAlert(response.message, 'error');
                }
            })
            .catch(error => {
                App.hideLoading();
                App.showAlert('An error occurred while saving the product', 'error');
                console.error('Error:', error);
            });
        });

        // SKU validation
        const skuInput = productForm.querySelector('#sku');
        if (skuInput) {
            skuInput.addEventListener('input', function() {
                // Convert to uppercase and remove spaces
                this.value = this.value.toUpperCase().replace(/\s/g, '');
            });
        }

        // Price validation
        const priceInput = productForm.querySelector('#price');
        if (priceInput) {
            priceInput.addEventListener('input', function() {
                const value = parseFloat(this.value);
                if (value < 0) {
                    this.value = 0;
                }
            });
        }

        // Quantity validation
        const quantityInput = productForm.querySelector('#quantity');
        if (quantityInput) {
            quantityInput.addEventListener('input', function() {
                const value = parseInt(this.value);
                if (value < 0) {
                    this.value = 0;
                }
            });
        }

        // Low stock threshold validation
        const thresholdInput = productForm.querySelector('#low_stock_threshold');
        if (thresholdInput) {
            thresholdInput.addEventListener('input', function() {
                const value = parseInt(this.value);
                if (value < 0) {
                    this.value = 0;
                }
            });
        }

        // Dynamic supplier loading
        const supplierSelect = productForm.querySelector('#supplier_id');
        if (supplierSelect && supplierSelect.options.length <= 1) {
            loadSuppliers();
        }
    }

    // Load suppliers dynamically
    function loadSuppliers() {
        App.makeRequest(AppConfig.url('suppliers/list'))
        .then(response => {
            if (response.suppliers) {
                const supplierSelect = productForm.querySelector('#supplier_id');
                if (supplierSelect) {
                    // Clear existing options except the first one
                    while (supplierSelect.options.length > 1) {
                        supplierSelect.removeChild(supplierSelect.lastChild);
                    }
                    
                    // Add supplier options
                    response.suppliers.forEach(supplier => {
                        const option = document.createElement('option');
                        option.value = supplier.supplier_id;
                        option.textContent = supplier.name;
                        supplierSelect.appendChild(option);
                    });
                }
            }
        })
        .catch(error => {
            console.error('Error loading suppliers:', error);
        });
    }
});