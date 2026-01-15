<?php
include 'db.php';

$sql = "INSERT INTO garments 
(item_code, item_name, category, size, color, quantity, price)
VALUES (
'$_POST[item_code]',
'$_POST[item_name]',
'$_POST[category]',
'$_POST[size]',
'$_POST[color]',
'$_POST[quantity]',
'$_POST[price]'
)";

$conn->query($sql);

header("Location: view_inventory.php");
?>
