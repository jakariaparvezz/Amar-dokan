<?php

require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

// Total products
$stmt = $pdo->query("SELECT COUNT(*) FROM products");
$totalProducts = $stmt->fetchColumn();

// Total customers
$stmt = $pdo->query("
    SELECT COUNT(*) FROM users
    WHERE role = 'customer'
");
$totalCustomers = $stmt->fetchColumn();

// Total orders
$stmt = $pdo->query("SELECT COUNT(*) FROM orders");
$totalOrders = $stmt->fetchColumn();

// Recent products
$stmt = $pdo->query("
    SELECT * FROM products
    ORDER BY id DESC
    LIMIT 5
");

$recentProducts = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - Amar Dokan</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #f5f7fb;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 230px;
            background: #1e293b;
            color: white;
            padding: 25px 15px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            margin: 5px 0;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #334155;
        }

        .admin-content {
            flex: 1;
            padding: 30px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 25px 0;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,.05);
        }

        .stat-card h3 {
            color: #64748b;
        }

        .stat-card p {
            font-size: 30px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        @media(max-width: 700px) {
            .admin-layout {
                flex-direction: column;
            }

            .sidebar {
                width: auto;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .admin-content {
                padding: 15px;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">

        <h2>Amar Dokan</h2>
        <p>Admin Panel</p>

        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
        <a href="add-product.php">Add Product</a>
        <a href="orders.php">Manage Orders</a>
        <a href="../index.php">View Store</a>
        <a href="../logout.php">Logout</a>

    </aside>

    <main class="admin-content">

        <h1>Dashboard</h1>

        <p>
            Welcome,
            <?= htmlspecialchars($_SESSION['user_name']) ?>
        </p>

        <div class="stats">

            <div class="stat-card">
                <h3>Total Products</h3>
                <p><?= $totalProducts ?></p>
            </div>

            <div class="stat-card">
                <h3>Total Customers</h3>
                <p><?= $totalCustomers ?></p>
            </div>

            <div class="stat-card">
                <h3>Total Orders</h3>
                <p><?= $totalOrders ?></p>
            </div>

        </div>

        <h2>Recent Products</h2>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($recentProducts as $product): ?>

                    <tr>

                        <td><?= $product['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($product['name']) ?>
                        </td>

                        <td>
                            ৳<?= number_format($product['price'], 2) ?>
                        </td>

                        <td><?= $product['stock'] ?></td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </main>

</div>

</body>
</html>