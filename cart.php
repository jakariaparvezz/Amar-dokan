
<?php
require_once "includes/db.php";
require_once "includes/auth.php";

// Initialize cart
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$cart = $_SESSION["cart"];

$cart_products = [];
$subtotal = 0;

// Fetch product information from database
if (!empty($cart)) {

    $product_ids = array_keys($cart);

    $placeholders = implode(",", array_fill(0, count($product_ids), "?"));

    $stmt = $pdo->prepare("
        SELECT id, name, price, stock, image
        FROM products
        WHERE id IN ($placeholders)
    ");

    $stmt->execute($product_ids);

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $foundIds = array_map('intval', array_column($products, 'id'));
    foreach ($product_ids as $requestedId) {
        if (!in_array((int)$requestedId, $foundIds, true)) {
            unset($_SESSION["cart"][$requestedId]);
        }
    }

    foreach ($products as $product) {

        $product_id = (int)$product["id"];

        $quantity = (int)$cart[$product_id];

        // Remove unavailable products
        if ((int)$product["stock"] <= 0) {
            unset($_SESSION["cart"][$product_id]);
            continue;
        }

        // Correct quantity if it exceeds stock
        if ($quantity > (int)$product["stock"]) {
            $quantity = (int)$product["stock"];

            $_SESSION["cart"][$product_id] = $quantity;
        }

        $product["quantity"] = $quantity;

        $product["total"] =
            (float)$product["price"] * $quantity;

        $subtotal += $product["total"];

        $cart_products[] = $product;
    }
}

// Delivery charge for MVP
$delivery_charge = 70;

$total = $subtotal + $delivery_charge;

// Cart message
$message = $_SESSION["cart_message"] ?? "";

unset($_SESSION["cart_message"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart | Amar Dokan</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        .cart-container {
            max-width: 1100px;
            margin: auto;
        }

        .cart-title {
            margin-bottom: 25px;
        }

        .cart-message {
            background: #e8f8ee;
            color: #166534;
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            align-items: start;
        }

        .cart-items {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr;
            gap: 18px;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-item-name {
            margin-bottom: 8px;
        }

        .cart-item-price {
            color: #15803d;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .cart-quantity {
            width: 75px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .cart-item-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        .remove-btn {
            border: none;
            background: #fee2e2;
            color: #b91c1c;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .update-cart-btn {
            background: #15803d;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
        }

        .cart-summary {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .summary-total {
            font-weight: bold;
            font-size: 20px;
        }

        .checkout-btn {
            display: block;
            width: 100%;
            text-align: center;
            margin-top: 20px;
            background: #15803d;
            color: white;
            padding: 14px;
            text-decoration: none;
            border-radius: 8px;
        }

        .continue-shopping {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #15803d;
        }

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
        }

        @media (max-width: 768px) {

            .cart-layout {
                grid-template-columns: 1fr;
            }

            .cart-item {
                grid-template-columns: 80px 1fr;
                gap: 12px;
            }

            .cart-item img {
                width: 80px;
                height: 80px;
            }

        }

    </style>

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

            <a href="cart.php">🛒 Cart</a>

            <a href="my-account.php">Account</a>

        </nav>

    </div>

</header>


<section class="section">

    <div class="container cart-container">

        <h1 class="cart-title">🛒 Shopping Cart</h1>


        <?php if ($message !== ""): ?>

            <div class="cart-message">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>


        <?php if (empty($cart_products)): ?>

            <div class="empty-cart">

                <h2>Your cart is empty!</h2>

                <p>
                    You haven't added any products to your cart yet.
                </p>

                <a href="products.php" class="primary-btn">
                    Browse Products
                </a>

            </div>

        <?php else: ?>


            <div class="cart-layout">


                <!-- CART PRODUCTS -->

                <div class="cart-items">

                    <form
                        action="actions/update-cart.php"
                        method="POST"
                    >
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">

                        <?php foreach ($cart_products as $product): ?>

                            <div class="cart-item">

                                <img
                                    src="<?= htmlspecialchars($product["image"] ?? "") ?>"
                                    alt="<?= htmlspecialchars($product["name"]) ?>"
                                >

                                <div>

                                    <h3 class="cart-item-name">

                                        <?= htmlspecialchars($product["name"]) ?>

                                    </h3>

                                    <p class="cart-item-price">

                                        ৳<?= number_format(
                                            (float)$product["price"],
                                            2
                                        ) ?>

                                    </p>

                                    <p>

                                        Available stock:
                                        <?= (int)$product["stock"] ?>

                                    </p>

                                    <label>

                                        Quantity:

                                        <input
                                            type="number"
                                            class="cart-quantity"
                                            name="quantities[<?= (int)$product["id"] ?>]"
                                            value="<?= (int)$product["quantity"] ?>"
                                            min="0"
                                            max="<?= (int)$product["stock"] ?>"
                                        >

                                    </label>

                                    <div class="cart-item-actions">

                                        <button
                                            type="submit"
                                            class="update-cart-btn"
                                        >
                                            Update Cart
                                        </button>

                                        <button
                                            type="submit"
                                            formaction="actions/remove-from-cart.php"
                                            formmethod="POST"
                                            name="product_id"
                                            value="<?= (int)$product["id"] ?>"
                                            class="remove-btn"
                                        >
                                            Remove
                                        </button>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>


                    </form>


                    <a href="products.php" class="continue-shopping">

                        ← Continue Shopping

                    </a>

                </div>


                <!-- CART SUMMARY -->

                <div class="cart-summary">

                    <h2>Order Summary</h2>


                    <div class="summary-row">

                        <span>Subtotal</span>

                        <span>
                            ৳<?= number_format($subtotal, 2) ?>
                        </span>

                    </div>


                    <div class="summary-row">

                        <span>Delivery Charge</span>

                        <span>
                            ৳<?= number_format($delivery_charge, 2) ?>
                        </span>

                    </div>


                    <div class="summary-row summary-total">

                        <span>Total</span>

                        <span>
                            ৳<?= number_format($total, 2) ?>
                        </span>

                    </div>


                    <a href="checkout.php" class="checkout-btn">

                        Proceed to Checkout →

                    </a>

                </div>


            </div>


        <?php endif; ?>

    </div>

</section>


<footer class="footer">

    <div class="footer-bottom">

        © <?= date("Y") ?> Amar Dokan

    </div>

</footer>

</body>

</html>
