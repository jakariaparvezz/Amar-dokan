<?php

require_once '../includes/db.php';
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../register.php");
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    die("Invalid request. Please go back and try again.");
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    $_SESSION['register_error'] = "All required fields must be filled.";
    header("Location: ../register.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['register_error'] = "Invalid email address.";
    header("Location: ../register.php");
    exit;
}

if (strlen($password) < 8) {
    $_SESSION['register_error'] = "Password must be at least 8 characters.";
    header("Location: ../register.php");
    exit;
}

if ($password !== $confirmPassword) {
    $_SESSION['register_error'] = "Passwords do not match.";
    header("Location: ../register.php");
    exit;
}

// Check duplicate email
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    $_SESSION['register_error'] = "Email already registered.";
    header("Location: ../register.php");
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// New users are always customers
$stmt = $pdo->prepare("
    INSERT INTO users (name, email, phone, password, role)
    VALUES (?, ?, ?, ?, 'customer')
");

try {
    $stmt->execute([
        $name,
        $email,
        $phone,
        $hashedPassword
    ]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        $_SESSION['register_error'] = "Email already registered.";
        header("Location: ../register.php");
        exit;
    }
    throw $e;
}

header("Location: ../login.php?registered=1");
exit;