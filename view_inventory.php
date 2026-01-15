<?php 
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventory</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Garment Inventory System</span>
        <span class="text-white">Welcome, <?php echo $_SESSION['username']; ?> | <a href="logout.php" class="btn btn-danger btn-sm">Logout</a></span>
    </div>
</nav>
<div class="container mt-4">

<h3>Garment Inventory</h3>

<table class="table table-bordered">
<tr>
    <th>Code</th>
    <th>Name</th>
    <th>Category</th>
    <th>Size</th>
    <th>Color</th>
    <th>Qty</th>
    <th>Price</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM garments");
while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['item_code']}</td>
        <td>{$row['item_name']}</td>
        <td>{$row['category']}</td>
        <td>{$row['size']}</td>
        <td>{$row['color']}</td>
        <td>{$row['quantity']}</td>
        <td>{$row['price']}</td>
    </tr>";
}
?>
</table>

<a href="add_garment.php" class="btn btn-success">Add New Item</a>

</div>
</body>
</html>
