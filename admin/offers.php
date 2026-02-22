<?php
include 'db.php';
include 'includes/header.php';

// ADD OFFER
if(isset($_POST['add'])){
  $title = $_POST['title'];
  $img = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  if(!is_dir("uploads/offers")){
      mkdir("uploads/offers", 0777, true);
  }

  move_uploaded_file($tmp,"uploads/offers/".$img);

  mysqli_query($conn,
    "INSERT INTO offers(title,image,status)
     VALUES('$title','$img',1)"
  );
  echo "<script>window.location='offers.php';</script>";
}

// DELETE OFFER
if(isset($_GET['del'])){
  $id = $_GET['del'];
  $o = mysqli_fetch_assoc(
      mysqli_query($conn,"SELECT image FROM offers WHERE id=$id")
  );
  if($o) {
      if(file_exists("uploads/offers/".$o['image'])) {
        unlink("uploads/offers/".$o['image']);
      }
      mysqli_query($conn,"DELETE FROM offers WHERE id=$id");
  }
  echo "<script>window.location='offers.php';</script>";
}

$q = mysqli_query($conn,"SELECT * FROM offers ORDER BY id DESC");
?>

<div class="admin-wrapper" style="display: flex; gap: 30px; flex-wrap: wrap;">
    
    <!-- Form Section -->
    <div class="admin-form-container" style="flex: 1; min-width: 300px; height: fit-content;">
        <div class="mb-20">
            <h2>Add New Offer</h2>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Offer Title</label>
                <input type="text" name="title" placeholder="Enter offer title" required>
            </div>
            <div class="form-group">
                <label>Offer Image</label>
                <input type="file" name="image" required>
            </div>
            <button type="submit" name="add" class="btn">Add Offer</button>
        </form>
    </div>

    <!-- Table Section -->
    <div class="table-container" style="flex: 2; min-width: 400px;">
        <div class="mb-20">
            <h2>Active Offers</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($o = mysqli_fetch_assoc($q)){ ?>
                <tr>
                    <td><img src="uploads/offers/<?php echo $o['image']; ?>" width="100" style="object-fit: cover; border-radius: 4px;"></td>
                    <td><?php echo $o['title']; ?></td>
                    <td>
                        <a href="?del=<?php echo $o['id']; ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;" onclick="return confirm('Delete offer?')">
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
