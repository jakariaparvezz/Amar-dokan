
<?php
require_once "../includes/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../cart.php");
    exit;
}

if (!verifyCsrfToken($_POST["csrf_token"] ?? "")) {
    die("Invalid request. Please refresh and try again.");
}

$product_id = (int)($_POST["product_id"] ?? 0);

if (isset($_SESSION["cart"][$product_id])) {

    unset($_SESSION["cart"][$product_id]);

    $_SESSION["cart_message"] = "Product removed from cart.";
}

header("Location: ../cart.php");
exit;
?>
