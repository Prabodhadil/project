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
<title>Add Garment</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Garment Inventory System</span>
        <span class="text-white">Welcome, <?php echo $_SESSION['username']; ?> | <a href="logout.php" class="btn btn-danger btn-sm">Logout</a></span>
    </div>
</nav>
<div class="container mt-4">
<h3>Add Garment</h3>
<form method="post">
<input class="form-control mb-2" name="item_code" placeholder="Item Code">
<input class="form-control mb-2" name="item_name" placeholder="Item Name">
<input class="form-control mb-2" name="category" placeholder="Category">
<input class="form-control mb-2" name="size" placeholder="Size">
<input class="form-control mb-2" name="color" placeholder="Color">
<input class="form-control mb-2" name="quantity" type="number" placeholder="Quantity">
<input class="form-control mb-2" name="unit_price" placeholder="Unit Price">
<button class="btn btn-primary" name="save">Save</button>
</form>


<?php
if(isset($_POST['save'])){
$sql="INSERT INTO garments(item_code,item_name,category,size,color,quantity,unit_price)
VALUES('$_POST[item_code]','$_POST[item_name]','$_POST[category]','$_POST[size]','$_POST[color]','$_POST[quantity]','$_POST[unit_price]')";
$conn->query($sql);
echo "<div class='alert alert-success mt-2'>Saved</div>";
}
?>
</body>
</html>