<?php
class Auth {
    public static function check() {
        return isset($_SESSION['user_id']);
    }

    public static function user() {
        if (self::check()) {
            return $_SESSION['user'];
        }
        return null;
    }

    public static function login($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user;
    }

    public static function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user']);
        session_destroy();
        
        // Clear remember me cookie
        if (isset($_COOKIE['remember_email'])) {
            setcookie('remember_email', '', time() - 3600, '/', '', false, true);
        }
    }

    public static function requireAuth() {
        if (!self::check()) {
            header('Location: ' . url('auth/login'));
            exit;
        }
    }

    public static function guest() {
        if (self::check()) {
            header('Location: ' . url('dashboard'));
            exit;
        }
    }
}
?>