<?php
include "db.php";

if(isset($_POST['submit'])){
    $brand_name = $_POST['brands_name'];
    mysqli_query($conn, "INSERT INTO brands (brands_name) VALUES ('$brand_name')");
    // Redirect back to create.php after adding
    header("Location:create.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Brand</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Add Brand</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="brands_name" class="form-label">Brand Name</label>
            <input type="text" name="brands_name" id="brands_name" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Save</button>
        <a href="create.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>