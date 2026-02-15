// Supplier Form JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const supplierForm = document.getElementById('supplier-form');
    
    if (supplierForm) {
        supplierForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!App.validateForm(supplierForm)) {
                return;
            }
            
            App.showLoading();
            
            const formData = new FormData(supplierForm);
            const isEdit = supplierForm.getAttribute('data-mode') === 'edit';
            const route = isEdit ? 'suppliers/update' : 'suppliers/store';
            
            App.makeRequest(AppConfig.url(route), {
                method: 'POST',
                body: formData
            })
            .then(response => {
                App.hideLoading();
                if (response.success) {
                    App.showAlert(response.message, 'success');
                    setTimeout(() => {
                        window.location.href = AppConfig.url('suppliers');
                    }, 1500);
                } else {
                    App.showAlert(response.message, 'error');
                }
            })
            .catch(error => {
                App.hideLoading();
                App.showAlert('An error occurred while saving the supplier', 'error');
                console.error('Error:', error);
            });
        });

        // Email validation
        const emailInput = supplierForm.querySelector('#email');
        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                const email = this.value.trim();
                if (email && !isValidEmail(email)) {
                    const errorElement = supplierForm.querySelector('#email-error');
                    if (errorElement) {
                        errorElement.textContent = 'Please enter a valid email address';
                    }
                }
            });
        }

        // Phone number validation (numeric only, max 10 digits)
        const phoneInput = supplierForm.querySelector('#phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                // Remove non-numeric characters
                let value = this.value.replace(/\D/g, '');
                
                // Limit to 10 digits
                if (value.length > 10) {
                    value = value.substring(0, 10);
                }
                
                this.value = value;
            });
        }
    }

    // Email validation helper
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
});