<?php
session_start();

// Include app configuration
require_once __DIR__ . '/config/app.php';

// Include auth helper
require_once __DIR__ . '/app/helpers/auth.php';

// Logout user
Auth::logout();

// Redirect to login page
header('Location: ' . url('auth/login'));
exit;
?>