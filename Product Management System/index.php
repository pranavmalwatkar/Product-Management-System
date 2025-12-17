<?php
require_once "config/database.php";
include "public/header.php";

$db = (new Database())->connect();
$products = $db->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- CREATE FORM -->
<form method="POST" action="actions/create.php" class="card p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Product Name" required>
        </div>
        <div class="col-md-3">
            <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="category" class="form-control" placeholder="Category" required>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary">Add</button>
        </div>
    </div>
</form>

<!-- READ TABLE -->
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Category</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($products as $p): ?>
<tr>
<form method="POST" action="actions/update.php">
    <td><?= $p["id"] ?><input type="hidden" name="id" value="<?= $p["id"] ?>"></td>
    <td><input name="name" value="<?= $p["name"] ?>" class="form-control"></td>
    <td><input name="price" value="<?= $p["price"] ?>" class="form-control"></td>
    <td><input name="category" value="<?= $p["category"] ?>" class="form-control"></td>
    <td>
        <button class="btn btn-success btn-sm">Update</button>
        <a href="actions/delete.php?id=<?= $p["id"] ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this item?')">Delete</a>
    </td>
</form>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<!-- CHART -->
<canvas id="chart" height="100"></canvas>

<script>
fetch("chart-data.php")
.then(res => res.json())
.then(data => {
    new Chart(document.getElementById("chart"), {
        type: "bar",
        data: {
            labels: data.labels,
            datasets: [{
                label: "Products per Category",
                data: data.values,
            }]
        }
    });
});
</script>

<?php include "public/footer.php"; ?>
