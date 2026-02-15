// Authentication JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('login-form');
    const signupForm = document.getElementById('signup-form'); // signup disabled; kept for backward compatibility

    // Login Form Handler
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!App.validateForm(loginForm)) {
                return;
            }
            
            App.showLoading();
            
            const formData = new FormData(loginForm);
            
            App.makeRequest(AppConfig.url('auth/login-process'), {
                method: 'POST',
                body: formData
            })
            .then(response => {
                App.hideLoading();
                if (response.success) {
                    App.showAlert(response.message, 'success');
                    setTimeout(() => {
                        window.location.href = AppConfig.url('dashboard');
                    }, 1000);
                } else {
                    App.showAlert(response.message, 'error');
                }
            })
            .catch(error => {
                App.hideLoading();
                App.showAlert('An error occurred during login', 'error');
                console.error('Login error:', error);
            });
        });
    }

    // Signup Form Handler
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!App.validateForm(signupForm)) {
                return;
            }
            
            // Additional password confirmation validation
            const password = signupForm.querySelector('#password').value;
            const confirmPassword = signupForm.querySelector('#confirm_password').value;
            
            if (password !== confirmPassword) {
                const errorElement = signupForm.querySelector('#confirm_password-error');
                if (errorElement) {
                    errorElement.textContent = 'Passwords do not match';
                }
                return;
            }
            
            App.showLoading();
            
            const formData = new FormData(signupForm);
            
            App.makeRequest(AppConfig.url('auth/signup-process'), {
                method: 'POST',
                body: formData
            })
            .then(response => {
                App.hideLoading();
                if (response.success) {
                    App.showAlert(response.message, 'success');
                    setTimeout(() => {
                        window.location.href = AppConfig.url('auth/login');
                    }, 2000);
                } else {
                    App.showAlert(response.message, 'error');
                }
            })
            .catch(error => {
                App.hideLoading();
                App.showAlert('An error occurred during signup', 'error');
                console.error('Signup error:', error);
            });
        });
        
        // Real-time password confirmation validation
        const confirmPasswordField = signupForm.querySelector('#confirm_password');
        const passwordField = signupForm.querySelector('#password');
        
        if (confirmPasswordField && passwordField) {
            confirmPasswordField.addEventListener('input', function() {
                const errorElement = signupForm.querySelector('#confirm_password-error');
                if (this.value && passwordField.value && this.value !== passwordField.value) {
                    if (errorElement) {
                        errorElement.textContent = 'Passwords do not match';
                    }
                } else {
                    if (errorElement) {
                        errorElement.textContent = '';
                    }
                }
            });
        }
    }
});