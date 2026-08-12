<?php
include 'db.php';
include 'includes/header.php';

// 1. Ensure Table Exists
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'banner'");
if(mysqli_num_rows($check_table) == 0){
    mysqli_query($conn, "CREATE TABLE banner (
        id INT AUTO_INCREMENT PRIMARY KEY,
        image VARCHAR(255)
    )");
} else {
    // Check if ID is auto_increment (if migrated from old single-row table)
    // For simplicity, we assume we can insert new rows.
    // If id=1 exists from before, we keep it.
}

$msg = "";
$error = "";

// ADD NEW SLIDE
if(isset($_POST['add_slide'])){
  $img = $_FILES['banner']['name'];
  $tmp = $_FILES['banner']['tmp_name'];

  if($img != ''){
    if(!is_dir("uploads/banners")){
        mkdir("uploads/banners", 0777, true);
    }

    if(move_uploaded_file($tmp, "uploads/banners/".$img)){
        $sql = "INSERT INTO banner (image) VALUES ('$img')";
        if(mysqli_query($conn, $sql)){
            $msg = "New slide added successfully!";
            echo "<script>alert('$msg'); window.location='banner.php';</script>";
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    } else {
        $error = "Upload failed.";
    }
  } else {
      $error = "Please select an image.";
  }
}

// DELETE SLIDE
if(isset($_GET['del'])){
    $del_id = $_GET['del'];
    $q = mysqli_query($conn, "SELECT image FROM banner WHERE id=$del_id");
    $r = mysqli_fetch_assoc($q);
    if($r){
        if(file_exists("uploads/banners/".$r['image'])){
            unlink("uploads/banners/".$r['image']);
        }
        mysqli_query($conn, "DELETE FROM banner WHERE id=$del_id");
        echo "<script>alert('Slide deleted'); window.location='banner.php';</script>";
    }
}

// Fetch All Slides
$slides = mysqli_query($conn, "SELECT * FROM banner");
?>

<div class="admin-wrapper" style="display: flex; gap: 30px; flex-wrap: wrap;">

    <!-- Add Form -->
    <div class="admin-form-container" style="flex: 1; min-width: 300px; height: fit-content;">
        <div class="mb-20">
            <h2>Add Banner Slide</h2>
        </div>

        <?php if($error){ ?>
            <p style="color: red; background: #ffebee; padding: 10px; border-radius: 5px;"><?php echo $error; ?></p>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Select Banner Image</label>
                <input type="file" name="banner" required>
                <small style="color: #666; display: block; margin-top: 5px;">Recommended size: 1920x600 px</small>
            </div>
            <button type="submit" name="add_slide" class="btn">Add Slide</button>
        </form>
    </div>

    <!-- List Slides -->
    <div class="table-container" style="flex: 2; min-width: 400px;">
        <div class="mb-20">
            <h2>Current Slides</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($slides)){ ?>
                <tr>
                    <td>
                        <img src="uploads/banners/<?php echo $row['image']; ?>" style="width: 200px; border-radius: 4px;">
                    </td>
                    <td>
                        <a href="?del=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this slide?');">Delete</a>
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
