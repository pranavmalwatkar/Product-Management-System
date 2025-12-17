<?php
require_once "config/database.php";
$db = (new Database())->connect();

$query = $db->query(
    "SELECT category, COUNT(*) total FROM products GROUP BY category"
);

$data = ["labels" => [], "values" => []];
foreach ($query as $row) {
    $data["labels"][] = $row["category"];
    $data["values"][] = $row["total"];
}
echo json_encode($data);
?>
