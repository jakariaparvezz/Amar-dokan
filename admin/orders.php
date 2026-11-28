<?php

require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

$stmt = $pdo->query("
    SELECT
        o.id,
        o.customer_name,
        o.phone,
        o.total_amount,
        o.status,
        o.created_at,
        u.email
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.id DESC
");

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Orders - Amar Dokan</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f7fa;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        .status {
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        @media(max-width: 700px) {
            table {
                font-size: 12px;
            }

            th, td {
                padding: 6px;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Order Management</h1>

    <a href="dashboard.php">← Dashboard</a>

    <br><br>

    <?php if (empty($orders)): ?>

        <h3>No orders yet.</h3>

    <?php else: ?>

        <table>

            <thead>

                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($orders as $order): ?>

                    <tr>

                        <td>
                            #<?= (int)$order['id'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['customer_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['phone']) ?>
                        </td>

                        <td>
                            ৳<?= number_format($order['total_amount'], 2) ?>
                        </td>

                        <td class="status">
                            <?= htmlspecialchars($order['status']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['created_at']) ?>
                        </td>

                        <td>

                            <a class="btn"
                               href="order-details.php?id=<?= (int)$order['id'] ?>">
                                Details
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</div>

</body>

</html>