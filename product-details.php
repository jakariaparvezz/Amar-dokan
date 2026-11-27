
<?php
require_once "includes/db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

$product = null;

if ($id) {

    $sql = "
        SELECT products.*, categories.name AS category_name
        FROM products
        LEFT JOIN categories
        ON products.category_id = categories.id
        WHERE products.id = :id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["id" => $id]);

    $product = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Product Details | Amar Dokan</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-container">

        <a href="index.php" class="logo">
            Amar<span>Dokan</span>
        </a>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
        </nav>

    </div>
</header>

<section class="section">
    <div class="container">

        <?php if (!$product): ?>

            <h2>Product not found.</h2>

            <a href="products.php" class="primary-btn">
                Back to Products
            </a>

        <?php else: ?>

            <div class="promotion-content">

                <div class="promotion-image">

                    <img
                        src="<?= htmlspecialchars($product["image"] ?? "") ?>"
                        alt="<?= htmlspecialchars($product["name"]) ?>"
                    >

                </div>

                <div>

                    <span class="section-label">
                        <?= htmlspecialchars(
                            $product["category_name"] ?? "Uncategorized"
                        ) ?>
                    </span>

                    <h2>
                        <?= htmlspecialchars($product["name"]) ?>
                    </h2>

                    <h2 style="color:#16a34a">
                        ৳<?= number_format($product["price"]) ?>
                    </h2>

                    <p>
                        <?= htmlspecialchars(
                            $product["description"] ?? "No description available."
                        ) ?>
                    </p>

                    <p style="margin:15px 0">
                        Available stock: <?= (int)$product["stock"] ?>
                    </p>

                    <?php if ($product["stock"] > 0): ?>

                        <button class="primary-btn" type="button">
                            Add to Cart
                        </button>

                    <?php else: ?>

                        <button class="primary-btn" disabled>
                            Out of Stock
                        </button>

                    <?php endif; ?>

                    <p style="margin-top:20px">
                        <a href="products.php">← Back to Products</a>
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>
</section>

</body>
</html>
