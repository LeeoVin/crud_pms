<?php
include "db.php";

if(isset($_POST['submit'])){
    $cat_name = $_POST['category_name'];
    mysqli_query($conn, "INSERT INTO categories (category_name) VALUES ('$cat_name')");
    // Redirect back to create.php after adding
    header("Location:create.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Category</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Add Category</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="category_name" class="form-label">Category Name</label>
            <input type="text" name="category_name" id="category_name" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Save</button>
        <a href="create.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>