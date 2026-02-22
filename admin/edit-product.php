<?php
include 'db.php';
include 'includes/header.php';

// SELF-HEALING: Ensure category column exists
$check_col = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'category'");
if(mysqli_num_rows($check_col) == 0){
    mysqli_query($conn, "ALTER TABLE products ADD COLUMN category VARCHAR(50) DEFAULT 'all'");
}

if(!isset($_GET['id'])){
    echo "<script>window.location='product.php';</script>";
    exit();
}

$id = $_GET['id'];
$msg = "";
$error = "";

// Handle Update
if(isset($_POST['update'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $product_link = mysqli_real_escape_string($conn, $_POST['product_link']);
    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if($img != ''){
        move_uploaded_file($tmp, "uploads/products/".$img);
        $sql = "UPDATE products SET name='$name', price='$price', category='$category', product_link='$product_link', image='$img' WHERE id=$id";
    } else {
        $sql = "UPDATE products SET name='$name', price='$price', category='$category', product_link='$product_link' WHERE id=$id";
    }

    if(mysqli_query($conn, $sql)){
        $msg = "Product updated successfully!";
        echo "<script>alert('$msg'); window.location='product.php';</script>";
    } else {
        $error = "Update Failed: " . mysqli_error($conn);
    }
}

// Fetch Data
$q = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$p = mysqli_fetch_assoc($q);

if(!$p){
   echo "Product not found.";
   exit(); 
}

// Safe check for category
$cat = isset($p['category']) ? $p['category'] : 'all';
?>

<div class="admin-form-container">
    <div class="mb-20">
        <h2>Edit Product</h2>
    </div>

    <?php if($error){ ?>
        <p style="color: red; background: #ffebee; padding: 10px; border-radius: 5px; margin-bottom: 15px;"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" value="<?php echo $p['name']; ?>" required>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="<?php echo $p['price']; ?>" required>
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category" required>
                <option value="fertilizer" <?php if($cat == 'fertilizer') echo 'selected'; ?>>Fertilizer</option>
                <option value="tools" <?php if($cat == 'tools') echo 'selected'; ?>>Garden Tools</option>
                <option value="other" <?php if($cat == 'other') echo 'selected'; ?>>Other</option>
            </select>
        </div>
        <div class="form-group">
            <label>Product Link (WhatsApp Catalog URL) - Optional</label>
            <input type="text" name="product_link" value="<?php echo isset($p['product_link']) ? $p['product_link'] : ''; ?>" placeholder="Enter custom product link">
        </div>
        <div class="form-group">
            <label>Product Image (Leave empty to keep current)</label>
            <input type="file" name="image">
        </div>
        
        <?php if($p['image']){ ?>
            <div class="mb-20">
                <p>Current Image:</p>
                <img src="uploads/products/<?php echo $p['image']; ?>" width="100" style="border-radius: 5px; border: 1px solid #ddd; padding: 2px;">
            </div>
        <?php } ?>

        <button type="submit" name="update" class="btn">Update Product</button>
        <a href="product.php" class="btn" style="background-color: #777; margin-left: 10px;">Cancel</a>
    </form>
</div>

</div> <!-- End of main-content -->
</body>
</html>
