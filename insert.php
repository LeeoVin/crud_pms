<?php
include "db.php";

$name = $_POST['product_name'];
$desc = $_POST['description'];
$category = $_POST['categories_id'];
$brand = $_POST['brands_id'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$path = "images/" . $image;

move_uploaded_file($tmp, $path);

$sql = "INSERT INTO products (categories_id, brands_id, product_name, description, image)
        VALUES ('$category', '$brand', '$name', '$desc', '$image')";

mysqli_query($conn, $sql);

header("Location: index.php");
?>