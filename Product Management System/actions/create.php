<?php
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $price = trim($_POST["price"]);
    $category = trim($_POST["category"]);

    if ($name && $price && $category) {
        $db = (new Database())->connect();
        $stmt = $db->prepare(
            "INSERT INTO products (name, price, category) VALUES (:name, :price, :category)"
        );
        $stmt->execute([
            ":name" => $name,
            ":price" => $price,
            ":category" => $category
        ]);
    }
    header("Location: ../index.php");
}
?>
