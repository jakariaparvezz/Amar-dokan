
<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../products.php");
    exit;
}

if (!verifyCsrfToken($_POST["csrf_token"] ?? "")) {
    die("Invalid request. Please refresh and try again.");
}

$product_id = (int)($_POST["product_id"] ?? 0);
$quantity = (int)($_POST["quantity"] ?? 1);

if ($product_id <= 0 || $quantity <= 0) {
    $_SESSION["cart_message"] = "Invalid product or quantity.";
    header("Location: ../products.php");
    exit;
}

// Find product from database
$stmt = $pdo->prepare("
    SELECT id, name, price, stock
    FROM products
    WHERE id = ?
");

$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    $_SESSION["cart_message"] = "Product not found.";
    header("Location: ../products.php");
    exit;
}

if ((int)$product["stock"] <= 0) {
    $_SESSION["cart_message"] = "This product is out of stock.";
    header("Location: ../product-details.php?id=" . $product_id);
    exit;
}

// Create cart if it does not exist
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$current_quantity = (int)($_SESSION["cart"][$product_id] ?? 0);

$new_quantity = $current_quantity + $quantity;

// Do not allow quantity to exceed stock
if ($new_quantity > (int)$product["stock"]) {
    $_SESSION["cart"][$product_id] = (int)$product["stock"];

    $_SESSION["cart_message"] =
        "Maximum available stock added to your cart.";
} else {
    $_SESSION["cart"][$product_id] = $new_quantity;

    $_SESSION["cart_message"] =
        $product["name"] . " added to cart successfully.";
}

header("Location: ../cart.php");
exit;
?>
