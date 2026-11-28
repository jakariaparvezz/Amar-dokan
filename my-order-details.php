<?php

require_once 'includes/db.php';
require_once 'includes/auth.php';

requireLogin();

$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$orderId) {
    die("Invalid order ID.");
}

// Important: Verify order belongs to current customer
$stmt = $pdo->prepare("
    SELECT *
    FROM orders
    WHERE id = ?
    AND user_id = ?
");

$stmt->execute([
    $orderId,
    $_SESSION['user_id']
]);

$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order not found.");
}

// Get order items
$stmt = $pdo->prepare("
    SELECT *
    FROM order_items
    WHERE order_id = ?
");

$stmt->execute([$orderId]);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Order Details</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        th {
            background: #2563eb;
            color: white;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Order #<?= (int)$order['id'] ?></h1>

    <a href="my-orders.php">← Back to My Orders</a>

    <hr>

    <h2>Delivery Information</h2>

    <p>
        <strong>Name:</strong>
        <?= htmlspecialchars($order['customer_name']) ?>
    </p>

    <p>
        <strong>Phone:</strong>
        <?= htmlspecialchars($order['phone']) ?>
    </p>

    <p>
        <strong>Address:</strong>
        <?= nl2br(htmlspecialchars($order['address'])) ?>
    </p>

    <p>
        <strong>Notes:</strong>
        <?= nl2br(htmlspecialchars($order['notes'] ?? '')) ?>
    </p>

    <p>
        <strong>Payment:</strong>
        <?= htmlspecialchars($order['payment_method']) ?>
    </p>

    <p>
        <strong>Status:</strong>
        <?= htmlspecialchars($order['status']) ?>
    </p>

    <p>
        <strong>Order Date:</strong>
        <?= htmlspecialchars($order['created_at']) ?>
    </p>

    <hr>

    <h2>Products</h2>

    <table>

        <thead>

            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>

        </thead>

        <tbody>

            <?php foreach ($items as $item): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($item['product_name']) ?>
                    </td>

                    <td>
                        ৳<?= number_format($item['price'], 2) ?>
                    </td>

                    <td>
                        <?= (int)$item['quantity'] ?>
                    </td>

                    <td>
                        ৳<?= number_format($item['line_total'], 2) ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

    <h2>
        Order Total:
        ৳<?= number_format($order['total_amount'], 2) ?>
    </h2>

</div>

</body>

</html>