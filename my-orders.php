<?php

require_once 'includes/db.php';
require_once 'includes/auth.php';

requireLogin();

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM orders
    WHERE user_id = ?
    ORDER BY id DESC
");

$stmt->execute([$userId]);

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Orders - Amar Dokan</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .order-card {
            background: white;
            margin-bottom: 20px;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .status {
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>My Orders</h1>

    <a href="index.php">← Continue Shopping</a>

    <br><br>

    <?php if (empty($orders)): ?>

        <div class="order-card">

            <h3>You haven't placed any orders yet.</h3>

            <a href="products.php" class="btn">
                Browse Products
            </a>

        </div>

    <?php else: ?>

        <?php foreach ($orders as $order): ?>

            <div class="order-card">

                <h3>
                    Order #<?= (int)$order['id'] ?>
                </h3>

                <p>
                    <strong>Date:</strong>
                    <?= htmlspecialchars($order['created_at']) ?>
                </p>

                <p>
                    <strong>Total:</strong>
                    ৳<?= number_format($order['total_amount'], 2) ?>
                </p>

                <p class="status">
                    <strong>Status:</strong>
                    <?= htmlspecialchars($order['status']) ?>
                </p>

                <p>
                    <strong>Payment:</strong>
                    <?= htmlspecialchars($order['payment_method']) ?>
                </p>

                <a class="btn"
                   href="my-order-details.php?id=<?= (int)$order['id'] ?>">

                    View Details

                </a>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>

</html>