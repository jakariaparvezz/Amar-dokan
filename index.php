
<?php
// ==========================================
// 1. DATABASE CONNECTION
// ==========================================
require_once "includes/db.php";


// ==========================================
// 2. GET CATEGORIES FROM DATABASE
// ==========================================
$categoryStmt = $pdo->query("
    SELECT * FROM categories
    ORDER BY name ASC
");

$categories = $categoryStmt->fetchAll();


// Category icons
$categoryIcons = [
    "Groceries" => "🛒",
    "Electronics" => "📱",
    "Fashion" => "👕",
    "Home & Living" => "🏠",
    "Beauty" => "✨",
    "Books" => "📚"
];


// ==========================================
// 3. GET FEATURED PRODUCTS FROM DATABASE
// ==========================================
$productStmt = $pdo->query("
    SELECT products.*, categories.name AS category_name
    FROM products
    LEFT JOIN categories
    ON products.category_id = categories.id
    ORDER BY products.id DESC
    LIMIT 8
");

$products = $productStmt->fetchAll();


// ==========================================
// 4. GET POPULAR PRODUCTS
// ==========================================
$popularStmt = $pdo->query("
    SELECT products.*, categories.name AS category_name
    FROM products
    LEFT JOIN categories
    ON products.category_id = categories.id
    ORDER BY products.stock DESC
    LIMIT 4
");

$popularProducts = $popularStmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Amar Dokan | Online Shopping</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>


<!-- ==========================================
     NAVBAR
========================================== -->

<?php require_once 'includes/auth.php'; ?>

<?php if (isLoggedIn()): ?>

    <a href="my-account.php">
        My Account
    </a>

    <?php if ($_SESSION['user_role'] === 'admin'): ?>

        <a href="admin/dashboard.php">
            Admin Dashboard
        </a>

    <?php endif; ?>

    <a href="logout.php">
        Logout
    </a>

<?php else: ?>

    <a href="login.php">
        Login
    </a>

    <a href="register.php">
        Register
    </a>

<?php endif; ?>



<header class="navbar">

    <div class="container nav-container">

        <a href="index.php" class="logo">
            Amar<span>Dokan</span>
        </a>


        <!-- SEARCH -->
        <form class="search-form"
              action="products.php"
              method="GET">

            <input
                type="text"
                name="search"
                placeholder="Search products..."
            >

            <button type="submit">
                🔍
            </button>

        </form>


        <!-- NAVIGATION -->
        <nav class="nav-links">

            <a href="index.php">Home</a>

            <a href="products.php">Products</a>

            <a href="#">Categories</a>

            <a href="#">Login</a>

            <a href="#">🛒 Cart</a>

        </nav>


        <!-- MOBILE MENU -->
        <button class="menu-toggle"
                id="menuToggle">
            ☰
        </button>

    </div>

</header>


<!-- ==========================================
     HERO SECTION
========================================== -->

<section class="hero">

    <div class="container hero-content">


        <!-- HERO TEXT -->
        <div class="hero-text">

            <span class="hero-tag">
                WELCOME TO AMAR DOKAN
            </span>

            <h1>
                Everything You Need,
                <br>
                <span>All in One Place.</span>
            </h1>

            <p>
                Discover quality products at affordable prices.
                Shop smarter, easier and faster with Amar Dokan.
            </p>

            <a href="products.php"
               class="primary-btn">
                Shop Now →
            </a>

        </div>


        <!-- HERO IMAGE -->
        <div class="hero-image">

            <img
                src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=900"
                alt="Fresh shopping products"
            >

        </div>

    </div>

</section>


<!-- ==========================================
     CATEGORIES SECTION
========================================== -->

<section class="section">

    <div class="container">


        <!-- SECTION TITLE -->
        <div class="section-heading">

            <div>

                <span class="section-label">
                    EXPLORE
                </span>

                <h2>Shop by Category</h2>

            </div>

            <a href="products.php"
               class="view-all">
                View All →
            </a>

        </div>


        <!-- CATEGORY CARDS -->
        <div class="category-grid">

            <?php foreach ($categories as $category): ?>

                <a href="products.php"
                   class="category-card">


                    <!-- CATEGORY ICON -->
                    <div class="category-icon">

                        <?= $categoryIcons[$category["name"]] ?? "🛍️" ?>

                    </div>


                    <!-- CATEGORY NAME -->
                    <h3>

                        <?= htmlspecialchars($category["name"]) ?>

                    </h3>

                </a>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<!-- ==========================================
     FEATURED PRODUCTS
========================================== -->

<section class="section products-section">

    <div class="container">


        <!-- SECTION TITLE -->
        <div class="section-heading">

            <div>

                <span class="section-label">
                    HANDPICKED FOR YOU
                </span>

                <h2>Featured Products</h2>

            </div>

            <a href="products.php"
               class="view-all">
                View All →
            </a>

        </div>


        <!-- PRODUCT GRID -->
        <div class="product-grid">


            <?php if (count($products) > 0): ?>


                <?php foreach ($products as $product): ?>


                    <!-- PRODUCT CARD -->
                    <div class="product-card">


                        <!-- PRODUCT IMAGE -->
                        <div class="product-image">

                            <img
                                src="<?= htmlspecialchars($product["image"] ?? "") ?>"
                                alt="<?= htmlspecialchars($product["name"]) ?>"
                            >

                            <span class="product-badge">

                                <?= $product["stock"] > 0
                                    ? "Available"
                                    : "Out of Stock" ?>

                            </span>

                        </div>


                        <!-- PRODUCT INFORMATION -->
                        <div class="product-info">


                            <!-- PRODUCT NAME -->
                            <h3>

                                <?= htmlspecialchars($product["name"]) ?>

                            </h3>


                            <!-- PRODUCT PRICE -->
                            <div class="product-price">

                                <span class="price">

                                    ৳<?= number_format($product["price"]) ?>

                                </span>

                            </div>


                            <!-- VIEW DETAILS -->
                            <a
                                href="product-details.php?id=<?= (int)$product["id"] ?>"
                                class="add-cart-btn"
                                style="display:block;text-align:center"
                            >

                                View Details

                            </a>

                        </div>

                    </div>


                <?php endforeach; ?>


            <?php else: ?>


                <p>No products available yet.</p>


            <?php endif; ?>


        </div>

    </div>

</section>


<!-- ==========================================
     PROMOTIONAL SECTION
========================================== -->

<section class="promotion-section">

    <div class="container promotion-content">


        <!-- PROMOTION TEXT -->
        <div>

            <span class="section-label">
                SPECIAL OFFER
            </span>

            <h2>
                Shopping Made
                <br>
                Simple & Affordable
            </h2>

            <p>
                Find your everyday essentials
                with great prices.
            </p>

            <a href="products.php"
               class="primary-btn">
                Explore Products →
            </a>

        </div>


        <!-- PROMOTION IMAGE -->
        <div class="promotion-image">

            <img
                src="https://images.unsplash.com/photo-1607082349566-187342175e2f?w=800"
                alt="Shopping promotion"
            >

        </div>

    </div>

</section>


<!-- ==========================================
     POPULAR PRODUCTS
========================================== -->

<section class="section">

    <div class="container">


        <!-- SECTION TITLE -->
        <div class="section-heading">

            <div>

                <span class="section-label">
                    CUSTOMER FAVORITES
                </span>

                <h2>Popular Products</h2>

            </div>

        </div>


        <!-- POPULAR PRODUCTS GRID -->
        <div class="product-grid">


            <?php if (count($popularProducts) > 0): ?>


                <?php foreach ($popularProducts as $product): ?>


                    <div class="product-card">


                        <!-- IMAGE -->
                        <div class="product-image">

                            <img
                                src="<?= htmlspecialchars($product["image"] ?? "") ?>"
                                alt="<?= htmlspecialchars($product["name"]) ?>"
                            >

                        </div>


                        <!-- PRODUCT INFO -->
                        <div class="product-info">


                            <h3>

                                <?= htmlspecialchars($product["name"]) ?>

                            </h3>


                            <div class="product-price">

                                <span class="price">

                                    ৳<?= number_format($product["price"]) ?>

                                </span>

                            </div>


                            <a
                                href="product-details.php?id=<?= (int)$product["id"] ?>"
                                class="add-cart-btn"
                                style="display:block;text-align:center"
                            >

                                View Details

                            </a>

                        </div>

                    </div>


                <?php endforeach; ?>


            <?php else: ?>


                <p>No popular products available.</p>


            <?php endif; ?>


        </div>

    </div>

</section>


<!-- ==========================================
     FOOTER
========================================== -->

<footer class="footer">

    <div class="container footer-grid">


        <!-- ABOUT -->
        <div>

            <a href="index.php"
               class="logo footer-logo">

                Amar<span>Dokan</span>

            </a>

            <p>
                Your trusted online shopping destination.
                Quality products, affordable prices.
            </p>

        </div>


        <!-- QUICK LINKS -->
        <div>

            <h3>Quick Links</h3>

            <a href="index.php">Home</a>

            <a href="products.php">Products</a>

            <a href="#">About Us</a>

            <a href="#">Contact</a>

        </div>


        <!-- CUSTOMER SERVICE -->
        <div>

            <h3>Customer Service</h3>

            <a href="#">Help Center</a>

            <a href="#">Delivery Information</a>

            <a href="#">Return Policy</a>

        </div>


        <!-- CONTACT -->
        <div>

            <h3>Contact</h3>

            <p>Bangladesh</p>

            <p>Email: support@amardokan.com</p>

        </div>


    </div>


    <!-- COPYRIGHT -->
    <div class="footer-bottom">

        <p>
            © <?= date("Y") ?> Amar Dokan.
            All rights reserved.
        </p>

    </div>

</footer>


<!-- JAVASCRIPT -->
<script src="assets/js/script.js"></script>


</body>

</html>
