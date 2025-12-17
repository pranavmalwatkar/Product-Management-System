<?php
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = (new Database())->connect();

    $stmt = $db->prepare(
        "UPDATE products SET name=?, price=?, category=? WHERE id=?"
    );
    $stmt->execute([
        $_POST["name"],
        $_POST["price"],
        $_POST["category"],
        $_POST["id"]
    ]);

    header("Location: ../index.php");
}
?>
