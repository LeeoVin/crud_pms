<?php
include "db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM products WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

Product Name:
<input type="text" name="product_name" value="<?php echo $row['product_name']; ?>">

Description:
<textarea name="description"><?php echo $row['description']; ?></textarea>

Category:
<input type="text" name="categories_id" value="<?php echo $row['categories_id']; ?>">

Brand:
<input type="text" name="brands_id" value="<?php echo $row['brands_id']; ?>">

Current Image:
<br>
<img src="images/<?php echo $row['image']; ?>" width="120">
<br>

Change Image:
<input type="file" name="image">

<br><br>
<button type="submit">Update</button>

</form>