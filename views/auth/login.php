<?php $title = 'Login'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Login</h2>
        
        <form id="login-form" class="auth-form">
            <?php echo CSRF::getTokenField(); ?>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
                <span class="error-message" id="email-error"></span>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <span class="error-message" id="password-error"></span>
            </div>
            
            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="remember" id="remember">
                    Remember me
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        
        <!-- Signup removed: application uses login-only access -->
    </div>
</div>

<script src="<?php echo asset('js/auth.js'); ?>"></script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>