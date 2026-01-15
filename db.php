<?php
$conn = new mysqli("localhost", "root", "", "garment_inventory");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
