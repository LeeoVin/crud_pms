<?php
include "db.php"; // connect to database

// Check if ID is passed
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Invalid product ID.");
}

$id = (int)$_GET['id'];

// Fetch product data
$sql = "SELECT * FROM products WHERE products_id = $id";
$result = mysqli_query($conn, $sql);
if(!$result || mysqli_num_rows($result) == 0){
    die("Product not found.");
}

$product = mysqli_fetch_assoc($result);

// Fetch categories for dropdown
$cat_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

// Fetch brands for dropdown
$brand_result = mysqli_query($conn, "SELECT * FROM brands ORDER BY brands_name ASC");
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
        <input type="hidden" name="products_id" value="<?php echo $product['products_id']; ?>">

        <!-- Product Name -->
        <div class="mb-3">
            <label for="product_name" class="form-label">Product Name</label>
            <input type="text" name="product_name" id="product_name" class="form-control" 
                   value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>

        <!-- Category Dropdown -->
        <div class="mb-3">
            <label for="categories_id" class="form-label">Category</label>
            <select name="categories_id" id="categories_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                <?php while($cat = mysqli_fetch_assoc($cat_result)): ?>
                    <option value="<?php echo $cat['categories_id']; ?>" 
                        <?php if($cat['categories_id'] == $product['categories_id']) echo "selected"; ?>>
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Brand Dropdown -->
        <div class="mb-3">
            <label for="brands_id" class="form-label">Brand</label>
            <select name="brands_id" id="brands_id" class="form-select" required>
                <option value="">-- Select Brand --</option>
                <?php while($brand = mysqli_fetch_assoc($brand_result)): ?>
                    <option value="<?php echo $brand['brands_id']; ?>" 
                        <?php if($brand['brands_id'] == $product['brands_id']) echo "selected"; ?>>
                        <?php echo htmlspecialchars($brand['brands_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Current Image & Upload New -->
        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <?php if(!empty($product['image']) && file_exists('images/'.$product['image'])): ?>
                <img src="images/<?php echo $product['image']; ?>" width="150" class="img-thumbnail mb-2"><br>
            <?php else: ?>
                <span class="text-muted">No image uploaded</span><br>
            <?php endif; ?>
            <label for="image" class="form-label mt-2">Upload New Image</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Update Product</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>