<?php
require_once "../config/database.php";

if (isset($_GET["id"])) {
    $db = (new Database())->connect();
    $stmt = $db->prepare("DELETE FROM products WHERE id=?");
    $stmt->execute([$_GET["id"]]);

    header("Location: ../index.php");
}
?>
