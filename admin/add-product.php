<?php
include 'db.php';
include 'includes/header.php';

// SELF-HEALING: Ensure products table exists and has category column
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'products'");
if(mysqli_num_rows($check_table) == 0){
    mysqli_query($conn, "CREATE TABLE products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        category VARCHAR(50) DEFAULT 'all',
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} else {
    // Check if product_link column exists, if not add it
    $check_link_col = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'product_link'");
    if(mysqli_num_rows($check_link_col) == 0){
        mysqli_query($conn, "ALTER TABLE products ADD COLUMN product_link TEXT");
    }
}

$msg = "";
$error = "";

if(isset($_POST['add'])){
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $price = mysqli_real_escape_string($conn, $_POST['price']);
  $category = mysqli_real_escape_string($conn, $_POST['category']);
  $product_link = mysqli_real_escape_string($conn, $_POST['product_link']); // New field
  $img = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  if($img != ''){
      if(!is_dir("uploads/products")){
          mkdir("uploads/products", 0777, true);
      }

      if(move_uploaded_file($tmp, "uploads/products/".$img)){
          $sql = "INSERT INTO products (name, price, category, product_link, image) VALUES ('$name', '$price', '$category', '$product_link', '$img')";
          if(mysqli_query($conn, $sql)){
              $msg = "Product added successfully!";
          } else {
              $error = "Database Error: " . mysqli_error($conn);
          }
      } else {
          $error = "Failed to upload image.";
      }
  } else {
      $error = "Please select an image.";
  }
}
?>

<div class="admin-form-container">
    <div class="mb-20">
        <h2>Add New Product</h2>
    </div>

    <?php if($msg){ ?>
        <p style="color: green; background: #e8f5e9; padding: 10px; border-radius: 5px; margin-bottom: 15px;"><?php echo $msg; ?></p>
    <?php } ?>
    
    <?php if($error){ ?>
        <p style="color: red; background: #ffebee; padding: 10px; border-radius: 5px; margin-bottom: 15px;"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" placeholder="Enter product name" required>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" placeholder="Enter price" required>
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category" required>
                <option value="fertilizer">Fertilizer</option>
                <option value="tools">Garden Tools</option>
                <option value="other">Other</option>
            </select>
        </div>
        <div class="form-group">
            <label>Product Link (WhatsApp Catalog URL) - Optional</label>
            <input type="text" name="product_link" placeholder="Enter custom product link (optional)">
        </div>
        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="image" required>
        </div>
        <button type="submit" name="add" class="btn">Add Product</button>
        <a href="product.php" class="btn" style="background-color: #777; margin-left: 10px;">Back to List</a>
    </form>
</div>

</div> <!-- End of main-content -->
</body>
</html>
