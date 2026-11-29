<?php
require_once "includes/db.php";
require_once "includes/auth.php";

$search = trim($_GET["search"] ?? "");
$categoryId = filter_input(INPUT_GET, "category_id", FILTER_VALIDATE_INT) ?: 0;
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

$sql = "
    SELECT products.*, categories.name AS category_name
    FROM products
    LEFT JOIN categories ON products.category_id = categories.id
";
$params = [];
$conditions = [];

if ($search !== "") {
    $conditions[] = "(products.name LIKE :search_name OR categories.name LIKE :search_category)";
    $params["search_name"] = "%$search%";
    $params["search_category"] = "%$search%";
}
if ($categoryId > 0) {
    $conditions[] = "products.category_id = :category_id";
    $params["category_id"] = $categoryId;
}
if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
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

            <select name="category_id" aria-label="Filter category">
                <option value="">All categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category['id'] ?>" <?= $categoryId === (int)$category['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">🔍</button>
        </form>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">🛒 Cart</a>
            <?php if (isLoggedIn()): ?>
                <a href="my-account.php">My Account</a>
                <a href="my-orders.php">My Orders</a>
                <?php if ($_SESSION['user_role'] === 'admin'): ?><a href="admin/dashboard.php">Admin</a><?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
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

        <?php if ($search !== "" || $categoryId > 0): ?>
            <p style="margin-bottom:20px">
                <?php if ($search !== ""): ?>Search: <strong><?= htmlspecialchars($search) ?></strong><?php endif; ?>
                <?php if ($categoryId > 0): ?>
                    <?php foreach ($categories as $category): if ((int)$category['id'] === $categoryId): ?>
                        Category: <strong><?= htmlspecialchars($category['name']) ?></strong>
                    <?php endif; endforeach; ?>
                <?php endif; ?>
                <a href="products.php">Clear filters</a>
            </p>
        <?php endif; ?>

        <div class="product-grid">

            <?php if (count($products) === 0): ?>

                <h3>No products found.</h3>

            <?php else: ?>

                <?php foreach ($products as $product): ?>

                    <div class="product-card">

                        <div class="product-image">

                            <a href="product-details.php?id=<?= (int)$product["id"] ?>">
                                <img
                                    src="<?= htmlspecialchars($product["image"] ?? "") ?>"
                                    alt="<?= htmlspecialchars($product["name"]) ?>"
                                >
                            </a>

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
