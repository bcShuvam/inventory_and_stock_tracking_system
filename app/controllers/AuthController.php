<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login() {
        Auth::guest();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->loginProcess();
            return;
        }
        
        require_once __DIR__ . '/../../views/auth/login.php';
    }

    // Signup has been disabled; keep method for backward compatibility if referenced.
    public function signup() {
        // Redirect any old signup URL hits to login
        header('Location: ' . url('auth/login'));
        exit;
    }

    public function loginProcess() {
        header('Content-Type: application/json');
        
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        if (empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Email and password are required']);
            return;
        }

        $user = $this->userModel->findByEmail($email);
        
        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'Email not found']);
            return;
        }

        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            echo json_encode(['success' => false, 'message' => 'Incorrect password']);
            return;
        }

        // Login user
        Auth::login($user);

        // Set remember me cookie if checked (simplified version without database token)
        if ($remember) {
            setcookie('remember_email', $email, time() + (30 * 24 * 60 * 60), '/', '', false, true);
        }

        echo json_encode(['success' => true, 'message' => 'Login successful']);
    }

    // Signup process has been disabled; method left as no-op for safety if called.
    public function signupProcess() {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Signup is disabled']);
    }

    public function logout() {
        Auth::logout();
        header('Location: ' . url('auth/login'));
        exit;
    }
}
?>