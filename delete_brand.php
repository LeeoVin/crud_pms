<?php
include "db.php";

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("No brand ID specified.");
}

$brands_id = (int)$_GET['id'];

// Check if any product uses this brand
$check = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM products WHERE brands_id=$brands_id");
$row = mysqli_fetch_assoc($check);

if($row['cnt'] > 0){
    die("Cannot delete brand: some products are using it.");
}

// Delete brand
mysqli_query($conn, "DELETE FROM brands WHERE brands_id=$brands_id");

header("Location: brands.php");
exit();
?>