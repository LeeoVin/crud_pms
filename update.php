<?php
include "db.php";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- PROCESS UPDATE ---
    $products_id = (int)$_POST['products_id'];
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $categories_id = (int)$_POST['categories_id'];
    $brands_id = (int)$_POST['brands_id'];

    // Handle image upload
    $image_sql = "";
    if(isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $image_name = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/".$image_name);
        $image_sql = ", image='$image_name'";
    }

    $sql = "UPDATE products SET 
            product_name='$product_name', 
            description='$description', 
            categories_id=$categories_id, 
            brands_id=$brands_id
            $image_sql
            WHERE products_id=$products_id";

    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit();
} else {
    // --- SHOW FORM ---
    if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
        die("No product ID specified.");
    }
    $products_id = (int)$_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM products WHERE products_id=$products_id");
    if(!$result || mysqli_num_rows($result) == 0){
        die("Product not found.");
    }
    $row = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<h2>Edit Product</h2>

<form action="update.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="products_id" value="<?php echo $row['products_id']; ?>">

    Product Name:
    <input type="text" name="product_name" class="form-control mb-2" value="<?php echo htmlspecialchars($row['product_name']); ?>" required>

    Description:
    <textarea name="description" class="form-control mb-2"><?php echo htmlspecialchars($row['description']); ?></textarea>

    Category:
    <input type="number" name="categories_id" class="form-control mb-2" value="<?php echo $row['categories_id']; ?>" required>

    Brand:
    <input type="number" name="brands_id" class="form-control mb-2" value="<?php echo $row['brands_id']; ?>" required>

    Current Image:
    <br>
    <?php if(!empty($row['image']) && file_exists('images/'.$row['image'])): ?>
        <img src="images/<?php echo $row['image']; ?>" width="120" class="mb-2">
    <?php else: ?>
        <span>No image uploaded</span><br>
    <?php endif; ?>

    Change Image:
    <input type="file" name="image" class="form-control mb-3">

    <button type="submit" class="btn btn-success">Update</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>
</div>
<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>