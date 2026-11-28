
<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../cart.php");
    exit;
}

if (!verifyCsrfToken($_POST["csrf_token"] ?? "")) {
    die("Invalid request. Please refresh and try again.");
}

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$quantities = $_POST["quantities"] ?? [];

if (!is_array($quantities)) {
    header("Location: ../cart.php");
    exit;
}

foreach ($quantities as $product_id => $quantity) {

    $product_id = (int)$product_id;
    $quantity = (int)$quantity;

    if ($product_id <= 0) {
        continue;
    }

    // Quantity 0 means remove the product
    if ($quantity <= 0) {
        unset($_SESSION["cart"][$product_id]);
        continue;
    }

    // Check current stock from database
    $stmt = $pdo->prepare("
        SELECT stock
        FROM products
        WHERE id = ?
    ");

    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        unset($_SESSION["cart"][$product_id]);
        continue;
    }

    $stock = (int)$product["stock"];

    if ($stock <= 0) {
        unset($_SESSION["cart"][$product_id]);
        continue;
    }

    // Quantity cannot exceed stock
    if ($quantity > $stock) {
        $quantity = $stock;
    }

    $_SESSION["cart"][$product_id] = $quantity;
}

$_SESSION["cart_message"] = "Cart updated successfully.";

header("Location: ../cart.php");
exit;
?>
