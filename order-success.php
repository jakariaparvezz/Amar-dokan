<?php

require_once 'includes/auth.php';

requireLogin();

$orderId = $_SESSION['last_order_id'] ?? null;

if (!$orderId) {
    header("Location: my-orders.php");
    exit;
}

unset($_SESSION['last_order_id']);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Order Successful - Amar Dokan</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
        }

        .success-box {
            max-width: 600px;
            margin: 80px auto;
            padding: 40px;
            text-align: center;
            background: white;
            border-radius: 15px;
        }

        .success-icon {
            font-size: 70px;
            color: green;
        }

        .order-id {
            font-size: 24px;
            font-weight: bold;
        }

        .success-box a {
            display: inline-block;
            margin: 10px;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

    </style>

</head>

<body>

<div class="success-box">

    <div class="success-icon">✓</div>

    <h1>Order Placed Successfully!</h1>

    <p>Thank you for shopping at Amar Dokan.</p>

    <p>Your order has been received.</p>

    <div class="order-id">
        Order #<?= (int)$orderId ?>
    </div>

    <p>Payment Method: Cash on Delivery</p>

    <a href="my-orders.php">
        View My Orders
    </a>

    <a href="index.php">
        Continue Shopping
    </a>

</div>

</body>

</html>