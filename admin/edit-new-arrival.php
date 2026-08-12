<?php
include 'db.php';
include 'includes/header.php';

if(!isset($_GET['id'])){
    echo "<script>window.location='new_arrival.php';</script>";
    exit();
}

$id = $_GET['id'];
$msg = "";
$error = "";

// Handle Update
if(isset($_POST['update'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $product_link = mysqli_real_escape_string($conn, $_POST['product_link']);
    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if($img != ''){
        // If new image is uploaded
        if(move_uploaded_file($tmp, "uploads/new_arrivals/".$img)){
            // Optional: delete old image file here if needed
            $sql = "UPDATE new_arrivals SET name='$name', price='$price', product_link='$product_link', image='$img' WHERE id=$id";
        } else {
            $error = "Failed to upload image.";
        }
    } else {
        // Keep existing image
        $sql = "UPDATE new_arrivals SET name='$name', price='$price', product_link='$product_link' WHERE id=$id";
    }

    if(empty($error)){
        if(mysqli_query($conn, $sql)){
            $msg = "New Arrival updated successfully!";
            echo "<script>alert('$msg'); window.location='new_arrival.php';</script>";
        } else {
            $error = "Update Failed: " . mysqli_error($conn);
        }
    }
}

// Fetch Data
$q = mysqli_query($conn, "SELECT * FROM new_arrivals WHERE id=$id");
$p = mysqli_fetch_assoc($q);

if(!$p){
   echo "New Arrival item not found.";
   exit(); 
}
?>

<div class="admin-form-container">
    <div class="mb-20">
        <h2>Edit New Arrival</h2>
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
                <img src="uploads/new_arrivals/<?php echo $p['image']; ?>" width="100" style="border-radius: 5px; border: 1px solid #ddd; padding: 2px;">
            </div>
        <?php } ?>

        <button type="submit" name="update" class="btn">Update New Arrival</button>
        <a href="new_arrival.php" class="btn" style="background-color: #777; margin-left: 10px;">Cancel</a>
    </form>
</div>

</div> <!-- End of main-content -->
</body>
</html>
