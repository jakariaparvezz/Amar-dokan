
<?php
require_once "includes/db.php";

$search = trim($_GET["search"] ?? "");

$sql = "
    SELECT products.*, categories.name AS category_name
    FROM products
    LEFT JOIN categories
    ON products.category_id = categories.id
";

$params = [];

if ($search !== "") {
    $sql .= " WHERE products.name LIKE :search
              OR categories.name LIKE :search";

    $params["search"] = "%$search%";
}

$sql .= " ORDER BY products.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products | Amar Dokan</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-container">

        <a href="index.php" class="logo">
            Amar<span>Dokan</span>
        </a>

        <form class="search-form" method="GET">
            <input
                type="text"
                name="search"
                placeholder="Search products..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <button type="submit">🔍</button>
        </form>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="#">Login</a>
            <a href="#">🛒 Cart</a>
        </nav>

        <button class="menu-toggle" id="menuToggle">☰</button>

    </div>
</header>

<section class="section">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-label">OUR COLLECTION</span>
                <h2>All Products</h2>
            </div>
        </div>

        <?php if ($search !== ""): ?>
            <p style="margin-bottom:20px">
                Search results for:
                <strong><?= htmlspecialchars($search) ?></strong>
            </p>
        <?php endif; ?>

        <div class="product-grid">

            <?php if (count($products) === 0): ?>

                <h3>No products found.</h3>

            <?php else: ?>

                <?php foreach ($products as $product): ?>

                    <div class="product-card">

                        <div class="product-image">

                            <img
                                src="<?= htmlspecialchars($product["image"] ?? "") ?>"
                                alt="<?= htmlspecialchars($product["name"]) ?>"
                            >

                        </div>

                        <div class="product-info">

                            <h3>
                                <?= htmlspecialchars($product["name"]) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars(
                                    $product["category_name"] ?? "Uncategorized"
                                ) ?>
                            </p>

                            <div class="product-price">

                                <span class="price">
                                    ৳<?= number_format($product["price"]) ?>
                                </span>

                            </div>

                            <p>
                                Stock:
                                <?= (int)$product["stock"] ?>
                            </p>

                            <a
                                class="add-cart-btn"
                                style="display:block;text-align:center"
                                href="product-details.php?id=<?= (int)$product["id"] ?>"
                            >
                                View Details
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>
</section>

<footer class="footer">
    <div class="footer-bottom">
        © <?= date("Y") ?> Amar Dokan
    </div>
</footer>

<script src="assets/js/script.js"></script>

</body>
</html>
