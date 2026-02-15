<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo CSRF::generateToken(); ?>">
    <title><?php echo $title ?? 'Inventory System'; ?></title>
    <link rel="icon" href="https://res.cloudinary.com/de5k88zrc/image/upload/v1770034948/Inventory_Stock_Tracking_system_upivzf.png" type="image/png">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <script src="<?php echo asset('js/config.js'); ?>"></script>
    <script src="<?php echo asset('js/image-upload.js'); ?>"></script>
</head>
<body class="<?php echo $_COOKIE['theme'] ?? 'light'; ?>-theme">
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2>Inventory Stock Tracking</h2>
            </div>
            
            <?php if (Auth::check()): ?>
            <div class="nav-menu">
                <?php 
                $currentRoute = $_GET['route'] ?? 'dashboard';
                $routeParts = explode('/', $currentRoute);
                $currentPage = $routeParts[0];
                ?>
                <a href="<?php echo url('dashboard'); ?>" 
                   class="nav-link <?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">
                   📊 Dashboard
                </a>
                <a href="<?php echo url('products'); ?>" 
                   class="nav-link <?php echo $currentPage === 'products' ? 'active' : ''; ?>">
                   📦 Products
                </a>
                <a href="<?php echo url('suppliers'); ?>" 
                   class="nav-link <?php echo $currentPage === 'suppliers' ? 'active' : ''; ?>">
                   🏢 Suppliers
                </a>
                <a href="<?php echo url('categories'); ?>" 
                   class="nav-link <?php echo $currentPage === 'categories' ? 'active' : ''; ?>">
                   📂 Categories
                </a>
                
                <div class="nav-user">
                    <span class="user-welcome"> <?php echo htmlspecialchars(Auth::user()['username'] ?? Auth::user()['email']); ?></span>
                    <button id="theme-toggle" class="theme-btn" title="Toggle Theme">🌙</button>
                    <a href="<?php echo url('auth/logout'); ?>" class="logout-btn" title="Logout">Logout</a>
                </div>
            </div>
            
            <!-- Mobile menu button -->
            <button class="mobile-menu-btn" id="mobile-menu-btn">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <?php endif; ?>
        </div>
    </nav>

    <main class="main-content">
        <div id="loading" class="loading hidden">
            <div class="spinner"></div>
        </div>
        
        <div id="alert-container" class="alert-container"></div>