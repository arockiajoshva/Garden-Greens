<?php
include 'db.php';
include 'includes/header.php';

// SELF-HEALING: Ensure table exists
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'new_arrivals'");
if(mysqli_num_rows($check_table) == 0){
    mysqli_query($conn, "CREATE TABLE new_arrivals (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        image VARCHAR(255),
        status INT DEFAULT 1
    )");
}

    // Check if product_link column exists, if not add it
    $check_link_col = mysqli_query($conn, "SHOW COLUMNS FROM new_arrivals LIKE 'product_link'");
    if(mysqli_num_rows($check_link_col) == 0){
        mysqli_query($conn, "ALTER TABLE new_arrivals ADD COLUMN product_link TEXT");
    }


$msg = "";
$error = "";

// ADD NEW ARRIVAL
if(isset($_POST['add'])){
  $name  = mysqli_real_escape_string($conn, $_POST['name']);
  $price = mysqli_real_escape_string($conn, $_POST['price']);
  $product_link = mysqli_real_escape_string($conn, $_POST['product_link']); // New field

  $img = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  if($img != ''){
      // Ensure directory exists
      if(!is_dir("uploads/new_arrivals")){
          mkdir("uploads/new_arrivals", 0777, true);
      }

      if(move_uploaded_file($tmp, "uploads/new_arrivals/".$img)){
          $sql = "INSERT INTO new_arrivals(name,price,product_link,image,status) VALUES('$name','$price','$product_link','$img',1)";
          if(mysqli_query($conn, $sql)){
              $msg = "New Arrival added successfully!";
              echo "<script>alert('$msg'); window.location='new_arrival.php';</script>";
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

// DELETE
if(isset($_GET['del'])){
  $id = $_GET['del'];

  $q = mysqli_query($conn,"SELECT image FROM new_arrivals WHERE id=$id");
  $r = mysqli_fetch_assoc($q);
  if($r) { 
      if(file_exists("uploads/new_arrivals/".$r['image'])) {
        unlink("uploads/new_arrivals/".$r['image']);
      }
      mysqli_query($conn,"DELETE FROM new_arrivals WHERE id=$id");
  }
  echo "<script>alert('Item deleted'); window.location='new_arrival.php';</script>";
}

$data = mysqli_query($conn,"SELECT * FROM new_arrivals ORDER BY id DESC");
?>

<div class="admin-wrapper" style="display: flex; gap: 30px; flex-wrap: wrap;">
    
    <!-- Form Section -->
    <div class="admin-form-container" style="flex: 1; min-width: 300px; height: fit-content;">
        <?php if($error) echo "<p style='color:red; margin-bottom:10px;'>$error</p>"; ?>
        <div class="mb-20">
            <h2>Add New Arrival</h2>
        </div>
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
                <label>Product Link (WhatsApp Catalog URL) - Optional</label>
                <input type="text" name="product_link" placeholder="Enter custom product link (optional)">
            </div>
            <div class="form-group">
                <label>Product Image</label>
                <input type="file" name="image" required>
            </div>
            <button name="add" class="btn">Add New Arrival</button>
        </form>
    </div>

    <!-- Table Section -->
    <div class="table-container" style="flex: 2; min-width: 400px;">
        <div class="mb-20">
            <h2>New Arrivals List</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($p = mysqli_fetch_assoc($data)){ ?>
                <tr>
                    <td><img src="uploads/new_arrivals/<?php echo $p['image']; ?>" width="60" height="60" style="object-fit: cover;"></td>
                    <td><?php echo $p['name']; ?></td>
                    <td>₹<?php echo $p['price']; ?></td>
                    <td>
                        <a href="edit-new-arrival.php?id=<?php echo $p['id']; ?>" class="btn btn-sm" style="padding: 6px 12px; font-size: 12px; background-color: #f39c12; color: white;">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="?del=<?php echo $p['id']; ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;" onclick="return confirm('Delete?')">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</div> <!-- End of main-content -->
</body>
</html>
