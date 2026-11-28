<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

requireLogin();

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$error = $_SESSION['checkout_error'] ?? '';
unset($_SESSION['checkout_error']);

$cartItems = [];
$subtotal = 0;
$ids = array_keys($_SESSION['cart']);
if ($ids) {
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $checkoutProducts = $stmt->fetchAll();
    $foundIds = array_map('intval', array_column($checkoutProducts, 'id'));
    foreach ($ids as $requestedId) {
        if (!in_array((int)$requestedId, $foundIds, true)) {
            unset($_SESSION['cart'][$requestedId]);
        }
    }
    if (empty($_SESSION['cart'])) {
        header("Location: cart.php");
        exit;
    }
    foreach ($checkoutProducts as $product) {
        $qty = (int)($_SESSION['cart'][$product['id']] ?? 0);
        if ($qty < 1 || $qty > (int)$product['stock']) {
            $error = 'Please update your cart quantities to match available stock before checkout.';
            break;
        }
        $subtotal += (float)$product['price'] * $qty;
        $cartItems[] = ['product' => $product, 'quantity' => $qty];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Amar Dokan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .checkout-wrap{max-width:850px;margin:35px auto;padding:20px}
        .checkout-card{background:#fff;border:1px solid #e5eae5;border-radius:12px;padding:25px;margin-bottom:20px}
        .checkout-card label{display:block;margin:14px 0 6px;font-weight:600}
        .checkout-card input,.checkout-card textarea{width:100%;padding:12px;border:1px solid #ddd;border-radius:7px}
        .checkout-card button{background:#15803d;color:#fff;border:0;border-radius:7px;padding:13px 20px;cursor:pointer}
        .checkout-error{padding:12px;background:#fee2e2;color:#991b1b;border-radius:7px;margin-bottom:15px}
    </style>
</head>
<body>
<header class="navbar"><div class="container nav-container">
    <a href="index.php" class="logo">Amar<span>Dokan</span></a>
    <nav class="nav-links"><a href="products.php">Products</a><a href="cart.php">Cart</a><a href="my-account.php">Account</a></nav>
</div></header>
<main class="checkout-wrap">
    <h1>Checkout</h1>
    <?php if ($error): ?><div class="checkout-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <div class="checkout-card">
        <h2>Order Summary</h2>
        <?php foreach ($cartItems as $row): ?>
            <p><?= htmlspecialchars($row['product']['name']) ?> × <?= (int)$row['quantity'] ?> — ৳<?= number_format((float)$row['product']['price'] * $row['quantity'], 2) ?></p>
        <?php endforeach; ?>
        <hr>
        <p><strong>Subtotal / Total: ৳<?= number_format($subtotal, 2) ?></strong></p>
        <p>Delivery charge: Free (MVP)</p>
    </div>
    <form class="checkout-card" action="actions/place-order.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
        <h2>Delivery Information</h2>
        <label for="customer_name">Full Name</label>
        <input id="customer_name" type="text" name="customer_name" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>" required>
        <label for="phone">Phone Number</label>
        <input id="phone" type="tel" name="phone" placeholder="01XXXXXXXXX" required>
        <label for="address">Delivery Address</label>
        <textarea id="address" name="address" rows="4" required placeholder="Enter your complete delivery address"></textarea>
        <label for="notes">Delivery Notes (Optional)</label>
        <textarea id="notes" name="notes" rows="3" placeholder="Additional instructions"></textarea>
        <h3>Payment Method</h3>
        <p>Cash on Delivery (COD)</p>
        <input type="hidden" name="payment_method" value="COD">
        <button type="submit">Place Order</button>
    </form>
</main>
</body>
</html>
