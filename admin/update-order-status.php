<?php

require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: orders.php");
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    die("Invalid request.");
}

$orderId = filter_input(
    INPUT_POST,
    'order_id',
    FILTER_VALIDATE_INT
);

$newStatus = $_POST['status'] ?? '';

$allowedStatuses = [
    'Pending',
    'Confirmed',
    'Cancelled'
];

if (!$orderId || !in_array($newStatus, $allowedStatuses, true)) {
    die("Invalid order or status.");
}

try {

    $pdo->beginTransaction();

    // Lock order
    $stmt = $pdo->prepare("
        SELECT id, status
        FROM orders
        WHERE id = ?
        FOR UPDATE
    ");

    $stmt->execute([$orderId]);

    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        throw new Exception("Order not found.");
    }

    $oldStatus = $order['status'];

    // Cancelled orders are final in this MVP
    if ($oldStatus === 'Cancelled' && $newStatus !== 'Cancelled') {
        throw new Exception(
            "A cancelled order cannot be reopened."
        );
    }

    // Restore stock only when cancelling for the first time
    if ($newStatus === 'Cancelled' && $oldStatus !== 'Cancelled') {

        $stmt = $pdo->prepare("
            SELECT product_id, quantity
            FROM order_items
            WHERE order_id = ?
        ");

        $stmt->execute([$orderId]);

        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $restoreStock = $pdo->prepare("
            UPDATE products
            SET stock = stock + ?
            WHERE id = ?
        ");

        foreach ($items as $item) {

            // Skip deleted products
            if ($item['product_id'] !== null) {

                $restoreStock->execute([
                    $item['quantity'],
                    $item['product_id']
                ]);

            }

        }

    }

    // Update order status
    $stmt = $pdo->prepare("
        UPDATE orders
        SET status = ?
        WHERE id = ?
    ");

    $stmt->execute([$newStatus, $orderId]);

    $pdo->commit();

    header("Location: order-details.php?id=" . $orderId);
    exit;

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die("Error: " . htmlspecialchars($e->getMessage()));
}