<?php
include "db.php";

// Handle Add Brand
if(isset($_POST['add_brand'])){
    $brands_name = mysqli_real_escape_string($conn, $_POST['brands_name']);
    if(!empty($brands_name)){
        mysqli_query($conn, "INSERT INTO brands (brands_name) VALUES ('$brands_name')");
        header("Location: brands.php");
        exit();
    }
}

// Handle Delete Brand
if(isset($_GET['delete_id'])){
    $brands_id = (int)$_GET['delete_id'];

    // Check if any product uses this brand
    $check = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM products WHERE brands_id=$brands_id");
    $row = mysqli_fetch_assoc($check);
    if($row['cnt'] == 0){
        mysqli_query($conn, "DELETE FROM brands WHERE brands_id=$brands_id");
    }
    header("Location: brands.php");
    exit();
}

// Fetch all brands
$brandQuery = mysqli_query($conn, "SELECT * FROM brands ORDER BY brands_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brands Management</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Brands Management</h2>

    <!-- Add Brand Form -->
    <form method="POST" class="mb-4 d-flex">
        <input type="text" name="brands_name" class="form-control me-2" placeholder="New Brand" required>
        <button type="submit" name="add_brand" class="btn btn-success">Add</button>
    </form>

    <!-- Brands Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Brand Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($brand = mysqli_fetch_assoc($brandQuery)): ?>
            <tr>
                <td><?php echo $brand['brands_id']; ?></td>
                <td><?php echo htmlspecialchars($brand['brands_name']); ?></td>
                <td>
                    <a href="brands.php?delete_id=<?php echo $brand['brands_id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this brand?');">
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