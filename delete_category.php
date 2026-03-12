<?php
include "db.php";

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("No category ID specified.");
}

$categories_id = (int)$_GET['id'];

// Check if any product uses this category
$check = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM products WHERE categories_id=$categories_id");
$row = mysqli_fetch_assoc($check);

if($row['cnt'] > 0){
    die("Cannot delete category: some products are using it.");
}

// Delete category
mysqli_query($conn, "DELETE FROM categories WHERE categories_id=$categories_id");

header("Location: categories.php");
exit();
?>