<?php

require_once '../includes/db.php';
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    die("Invalid request.");
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare("
    SELECT id, name, email, password, role
    FROM users
    WHERE email = ?
");

$stmt->execute([$email]);

$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {

    $_SESSION['login_error'] = "Invalid email or password.";

    header("Location: ../login.php");
    exit;
}

// Prevent session fixation
session_regenerate_id(true);

// Store session information
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_role'] = $user['role'];

// Redirect based on role
if ($user['role'] === 'admin') {
    header("Location: ../admin/dashboard.php");
} else {
    header("Location: ../my-account.php");
}

exit;