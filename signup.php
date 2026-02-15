<?php

require_once __DIR__ . '/app/models/User.php';

// User data
$username = 'Shuvam';
$email    = 'shuvam@gmail.com';
$password = 'shuvam@123';

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Create User model instance
$userModel = new User();

// Check if email already exists
if ($userModel->emailExists($email)) {
    echo "Error: Email already exists!";
    exit;
}

// Prepare user data
$userData = [
    'username' => $username,
    'email'    => $email,
    'password' => $hashedPassword
];

try {
    // Create the user
    if ($userModel->create($userData)) {
        echo "User created successfully!";
        echo "<br>Username: " . $username;
        echo "<br>Email: " . $email;
    } else {
        echo "Error: Failed to create user!";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>