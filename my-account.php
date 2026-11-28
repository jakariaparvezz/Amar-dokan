<?php

require_once 'includes/auth.php';

requireLogin();

$user = currentUser();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Account - Amar Dokan</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="container">

    <h1>Welcome, <?= htmlspecialchars($user['name']) ?>!</h1>

    <div class="account-card">

        <p>
            <strong>Name:</strong>
            <?= htmlspecialchars($user['name']) ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= htmlspecialchars($user['email']) ?>
        </p>

        <p>
            <strong>Account Type:</strong>
            <?= htmlspecialchars($user['role']) ?>
        </p>

        <a href="products.php">Continue Shopping</a>

        <br><br>

        <a href="logout.php">Logout</a>

    </div>

</div>

</body>
</html>