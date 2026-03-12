<?php
include "db.php";

// Handle Add Category
if(isset($_POST['add_category'])){
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    if(!empty($category_name)){
        mysqli_query($conn, "INSERT INTO categories (category_name) VALUES ('$category_name')");
        header("Location: categories.php");
        exit();
    }
}

// Handle Delete Category
if(isset($_GET['delete_id'])){
    $categories_id = (int)$_GET['delete_id'];

    // Check if any product uses this category
    $check = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM products WHERE categories_id=$categories_id");
    $row = mysqli_fetch_assoc($check);
    if($row['cnt'] == 0){
        mysqli_query($conn, "DELETE FROM categories WHERE categories_id=$categories_id");
    }
    header("Location: categories.php");
    exit();
}

// Fetch all categories
$catQuery = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories Management</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Categories Management</h2>

    <!-- Add Category Form -->
    <form method="POST" class="mb-4 d-flex">
        <input type="text" name="category_name" class="form-control me-2" placeholder="New Category" required>
        <button type="submit" name="add_category" class="btn btn-success">Add</button>
    </form>

    <!-- Categories Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($cat = mysqli_fetch_assoc($catQuery)): ?>
            <tr>
                <td><?php echo $cat['categories_id']; ?></td>
                <td><?php echo htmlspecialchars($cat['category_name']); ?></td>
                <td>
                    <a href="categories.php?delete_id=<?php echo $cat['categories_id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this category?');">
                       Delete
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-secondary">Home</a>
</div>
<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>