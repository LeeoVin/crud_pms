<?php
$id = $_GET['products_id'];

$sql = "SELECT * FROM products WHERE products_id=$id";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>