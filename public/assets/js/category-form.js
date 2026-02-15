// Category Form JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const categoryForm = document.getElementById('category-form');
    
    if (categoryForm) {
        categoryForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!App.validateForm(categoryForm)) {
                return;
            }
            
            App.showLoading();
            
            const formData = new FormData(categoryForm);
            const isEdit = categoryForm.getAttribute('data-mode') === 'edit';
            const route = isEdit ? 'categories/update' : 'categories/store';
            
            App.makeRequest(AppConfig.url(route), {
                method: 'POST',
                body: formData
            })
            .then(response => {
                App.hideLoading();
                if (response.success) {
                    App.showAlert(response.message, 'success');
                    setTimeout(() => {
                        window.location.href = AppConfig.url('categories');
                    }, 1500);
                } else {
                    App.showAlert(response.message, 'error');
                }
            })
            .catch(error => {
                App.hideLoading();
                App.showAlert('An error occurred while saving the category', 'error');
                console.error('Error:', error);
            });
        });

        // Category name validation
        const nameInput = categoryForm.querySelector('#name');
        if (nameInput) {
            nameInput.addEventListener('input', function() {
                // Trim whitespace and validate length
                const value = this.value.trim();
                if (value.length > 100) {
                    const errorElement = categoryForm.querySelector('#name-error');
                    if (errorElement) {
                        errorElement.textContent = 'Category name must be 100 characters or less';
                    }
                } else {
                    const errorElement = categoryForm.querySelector('#name-error');
                    if (errorElement) {
                        errorElement.textContent = '';
                    }
                }
            });
        }
    }
});