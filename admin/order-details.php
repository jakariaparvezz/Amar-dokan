<?php

require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$orderId) {
    die("Invalid order ID.");
}

// Get order
$stmt = $pdo->prepare("
    SELECT *
    FROM orders
    WHERE id = ?
");

$stmt->execute([$orderId]);

$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order not found.");
}

// Get ordered products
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

    <link rel="stylesheet" href="../assets/css/style.css">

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

        .btn {
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Order #<?= (int)$order['id'] ?></h1>

    <a href="orders.php">← Back to Orders</a>

    <hr>

    <h2>Customer Information</h2>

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
        <strong>Date:</strong>
        <?= htmlspecialchars($order['created_at']) ?>
    </p>

    <p>
        <strong>Status:</strong>
        <?= htmlspecialchars($order['status']) ?>
    </p>

    <hr>

    <h2>Ordered Products</h2>

    <table>

        <thead>

            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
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
        Total:
        ৳<?= number_format($order['total_amount'], 2) ?>
    </h2>

    <hr>

    <h2>Update Order Status</h2>

    <form action="update-order-status.php" method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars(csrfToken()) ?>">

        <input type="hidden"
               name="order_id"
               value="<?= (int)$order['id'] ?>">

        <select name="status" required>

            <?php
            $statuses = ['Pending', 'Confirmed', 'Cancelled'];

            foreach ($statuses as $status):
            ?>

                <option
                    value="<?= $status ?>"
                    <?= $order['status'] === $status ? 'selected' : '' ?>>

                    <?= $status ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button class="btn" type="submit">
            Update Status
        </button>

    </form>

</div>

</body>

</html>