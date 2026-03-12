<?php
include "db.php";

// Fetch categories
$catQuery = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

// Fetch brands
$brandQuery = mysqli_query($conn, "SELECT * FROM brands ORDER BY brands_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <!-- Bootstrap CSS -->
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Add Product</h2>

    <form action="insert.php" method="POST" enctype="multipart/form-data">
        <!-- Product Name -->
        <div class="mb-3">
            <label for="product_name" class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" id="product_name" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" id="description"></textarea>
        </div>

        <!-- Category Dropdown -->
        <div class="mb-3">
            <label for="categories_id" class="form-label">Category</label>
            <div class="d-flex align-items-center">
                <select name="categories_id" class="form-select me-2" id="categories_id" required>
                    <option value="">-- Select Category --</option>
                    <?php while($cat = mysqli_fetch_assoc($catQuery)) { ?>
                        <option value="<?php echo $cat['categories_id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
                    <?php } ?>
                </select>
                <a href="add_category.php" class="btn btn-secondary btn-sm">Add New</a>
            </div>
        </div>

        <!-- Brand Dropdown -->
        <div class="mb-3">
            <label for="brands_id" class="form-label">Brand</label>
            <div class="d-flex align-items-center">
                <select name="brands_id" class="form-select me-2" id="brands_id" required>
                    <option value="">-- Select Brand --</option>
                    <?php while($brand = mysqli_fetch_assoc($brandQuery)) { ?>
                        <option value="<?php echo $brand['brands_id']; ?>"><?php echo htmlspecialchars($brand['brands_name']); ?></option>
                    <?php } ?>
                </select>
                <a href="add_brand.php" class="btn btn-secondary btn-sm">Add New</a>
            </div>
        </div>

        <!-- Image Upload -->
        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" name="image" class="form-control" id="image">
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-success">Save</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<!-- Bootstrap JS Bundle -->
<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>