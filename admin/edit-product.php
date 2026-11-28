<?php

require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid product ID.");
}

// Get product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);

$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

// Get categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die("Invalid request.");
    }

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $categoryId = $_POST['category_id'] ?? '';
    $imageUrl = trim($_POST['image'] ?? '');
    $categoryId = filter_var($categoryId, FILTER_VALIDATE_INT);

    if (
        $name === '' ||
        $price === '' ||
        $stock === '' ||
        $categoryId === ''
    ) {
        $error = "Please fill in all required fields.";
    } elseif (!is_numeric($price) || $price < 0) {
        $error = "Invalid price.";
    } elseif (!filter_var($stock, FILTER_VALIDATE_INT) || $stock < 0) {
        $error = "Invalid stock quantity.";
    } elseif (!$categoryId || $categoryId < 1) {
        $error = "Please select a valid category.";
    } elseif ($imageUrl !== '' && !filter_var($imageUrl, FILTER_VALIDATE_URL)) {
        $error = "Please enter a valid image URL.";
    } else {

        $stmt = $pdo->prepare("
            UPDATE products
            SET name = ?,
                description = ?,
                price = ?,
                stock = ?,
                category_id = ?,
                image = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $name,
            $description,
            $price,
            $stock,
            $categoryId,
            $imageUrl,
            $id
        ]);

        header("Location: products.php?updated=1");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Product</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .form-container {
            max-width: 650px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        input, textarea, select {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px;
            box-sizing: border-box;
        }

        button {
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>

</head>

<body>

<div class="form-container">

    <h1>Edit Product</h1>

    <a href="products.php">← Back to Products</a>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars(csrfToken()) ?>">

        <label>Product Name</label>

        <input type="text"
               name="name"
               value="<?= htmlspecialchars($product['name']) ?>"
               required>

        <label>Description</label>

        <textarea name="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

        <label>Price</label>

        <input type="number"
               name="price"
               step="0.01"
               min="0"
               value="<?= htmlspecialchars($product['price']) ?>"
               required>

        <label>Stock</label>

        <input type="number"
               name="stock"
               min="0"
               value="<?= htmlspecialchars($product['stock']) ?>"
               required>

        <label>Category</label>

        <select name="category_id" required>

            <?php foreach ($categories as $category): ?>

                <option
                    value="<?= $category['id'] ?>"
                    <?= $category['id'] == $product['category_id'] ? 'selected' : '' ?>>

                    <?= htmlspecialchars($category['name']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <label>Image URL</label>

        <input type="url"
               name="image"
               value="<?= htmlspecialchars($product['image'] ?? '') ?>">

        <button type="submit">Update Product</button>

    </form>

</div>

</body>
</html>