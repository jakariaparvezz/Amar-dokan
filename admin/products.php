<?php

require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

$stmt = $pdo->query("
    SELECT products.*, categories.name AS category_name
    FROM products
    LEFT JOIN categories ON products.category_id = categories.id
    ORDER BY products.id DESC
");

$products = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Products</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #f5f7fb;
        }

        .admin-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
            background: white;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            color: white;
            background: #2563eb;
            text-decoration: none;
            border-radius: 5px;
        }

        .delete-btn {
            background: #dc2626;
            border: none;
            color: white;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="admin-container">

    <h1>Manage Products</h1>

    <a class="btn" href="dashboard.php">Dashboard</a>
    <a class="btn" href="add-product.php">+ Add Product</a>

    <br><br>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($products as $product): ?>

                    <tr>

                        <td><?= $product['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($product['name']) ?>
                        </td>

                        <td>
                            ৳<?= number_format($product['price'], 2) ?>
                        </td>

                        <td><?= $product['stock'] ?></td>

                        <td><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?></td>

                        <td>

                            <a class="btn"
                               href="edit-product.php?id=<?= $product['id'] ?>">
                                Edit
                            </a>

                            <form action="delete-products.php"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Delete this product?');">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= htmlspecialchars(csrfToken()) ?>">

                                <input type="hidden"
                                       name="id"
                                       value="<?= $product['id'] ?>">

                                <button class="delete-btn" type="submit">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>