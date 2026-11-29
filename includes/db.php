<?php

$host = "sql107.infinityfree.com";
$dbname = "if0_43563454_amar_dokan";
$username = "if0_43563454";
$password = "JPJakaria";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log($e->getMessage());
    die("Database connection failed. Please try again later.");

}
?>