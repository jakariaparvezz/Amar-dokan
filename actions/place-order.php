<?php

require_once '../includes/db.php';
require_once '../includes/auth.php';

requireLogin('../login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../checkout.php");
    exit;
}

// CSRF protection
if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    die("Invalid request. Please refresh the page.");
}

// Check cart
if (empty($_SESSION['cart'])) {
    header("Location: ../cart.php");
    exit;
}

// Customer information
$customerName = trim($_POST['customer_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$notes = trim($_POST['notes'] ?? '');

$paymentMethod = 'COD';

// Basic validation
if ($customerName === '' || $phone === '' || $address === '') {
    $_SESSION['checkout_error'] = "Please fill in all required fields.";
    header("Location: ../checkout.php");
    exit;
}

$phone = preg_replace('/[\s\-]/', '', $phone);

if (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
    $_SESSION['checkout_error'] =
        "Please enter a valid Bangladeshi phone number.";

    header("Location: ../checkout.php");
    exit;
}

$cart = $_SESSION['cart'];

try {

    // Start database transaction
    $pdo->beginTransaction();

    $totalAmount = 0;
    $orderProducts = [];

    // Validate products and stock
    foreach ($cart as $productId => $quantity) {

        $productId = (int)$productId;
        $quantity = (int)$quantity;

        if ($productId <= 0 || $quantity <= 0) {
            throw new Exception("Invalid cart item.");
        }

        // Lock product row to prevent simultaneous overselling
        $stmt = $pdo->prepare("
            SELECT id, name, price, stock
            FROM products
            WHERE id = ?
            FOR UPDATE
        ");

        $stmt->execute([$productId]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            throw new Exception("A product in your cart no longer exists.");
        }

        if ($quantity > (int)$product['stock']) {
            throw new Exception(
                "Insufficient stock for " . $product['name']
            );
        }

        $price = (float)$product['price'];
        $lineTotal = $price * $quantity;

        $totalAmount += $lineTotal;

        $orderProducts[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $price,
            'quantity' => $quantity,
            'line_total' => $lineTotal
        ];
    }

    // Create order
    $stmt = $pdo->prepare("
        INSERT INTO orders (
            user_id,
            customer_name,
            phone,
            address,
            notes,
            payment_method,
            total_amount,
            status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')
    ");

    $stmt->execute([
        $_SESSION['user_id'],
        $customerName,
        $phone,
        $address,
        $notes,
        $paymentMethod,
        $totalAmount
    ]);

    $orderId = $pdo->lastInsertId();

    // Insert order items
    $itemStmt = $pdo->prepare("
        INSERT INTO order_items (
            order_id,
            product_id,
            product_name,
            price,
            quantity,
            line_total
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    // Reduce stock
    $stockStmt = $pdo->prepare("
        UPDATE products
        SET stock = stock - ?
        WHERE id = ? AND stock >= ?
    ");

    foreach ($orderProducts as $item) {

        $itemStmt->execute([
            $orderId,
            $item['id'],
            $item['name'],
            $item['price'],
            $item['quantity'],
            $item['line_total']
        ]);

        $stockStmt->execute([
            $item['quantity'],
            $item['id'],
            $item['quantity']
        ]);

        if ($stockStmt->rowCount() !== 1) {
            throw new Exception(
                "Stock changed while placing your order."
            );
        }
    }

    // Commit all database changes
    $pdo->commit();

    // Clear cart after successful order
    unset($_SESSION['cart']);

    // Save order ID for confirmation page
    $_SESSION['last_order_id'] = $orderId;

    header("Location: ../order-success.php");
    exit;

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['checkout_error'] = $e->getMessage();

    header("Location: ../checkout.php");
    exit;
}