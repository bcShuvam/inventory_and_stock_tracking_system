<?php
// Application Configuration

// Auto-detect base URL (no hard-coded project path)
function getBaseUrl() {
    // Check if running in CLI mode
    if (php_sapi_name() === 'cli') {
        // In CLI we don't have HTTP context; just return a placeholder.
        // This is only used for local debugging tools, not real HTTP responses.
        return 'http://localhost';
    }
    
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Prefer REQUEST_URI to infer the base path dynamically
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';

    $basePath = '';
    if (strpos($requestUri, '/public/index.php') !== false) {
        $basePath = substr($requestUri, 0, strpos($requestUri, '/public/index.php'));
    } elseif (strpos($requestUri, '/public/') !== false) {
        $basePath = substr($requestUri, 0, strpos($requestUri, '/public/'));
    } else {
        $basePath = '';
    }

    return rtrim($protocol . '://' . $host . $basePath, '/');
}

// Define constants
define('BASE_URL', getBaseUrl());
define('PUBLIC_URL', BASE_URL . '/public');
define('ASSETS_URL', PUBLIC_URL . '/assets');

// Helper functions
function url($path = '') {
    if (empty($path)) {
        return PUBLIC_URL . '/index.php';
    }
    
    // Handle paths with additional parameters (like edit&id=1)
    if (strpos($path, '&') !== false) {
        return PUBLIC_URL . '/index.php?route=' . $path;
    }
    
    return PUBLIC_URL . '/index.php?route=' . $path;
}

function asset($path) {
    return ASSETS_URL . '/' . $path;
}
?>