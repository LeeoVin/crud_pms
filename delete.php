<?php
include "db.php";

// Make sure ID is passed
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("No product ID specified.");
}

$products_id = (int)$_GET['id'];

// Delete the product
$sql = "DELETE FROM products WHERE products_id = $products_id";
mysqli_query($conn, $sql);

// Redirect back to index
header("Location: index.php");
exit();
?>