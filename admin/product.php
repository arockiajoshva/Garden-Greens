<?php
include 'db.php';
include 'includes/header.php';
$q = mysqli_query($conn,"SELECT * FROM products ORDER BY id DESC");
?>

<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center;" class="mb-20">
        <h2>All Products</h2>
        <a href="add-product.php" class="btn"><i class="fas fa-plus"></i> Add New Product</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($p = mysqli_fetch_assoc($q)){ ?>
            <tr>
                <td>
                    <img src="uploads/products/<?php echo $p['image']; ?>" width="60" height="60" style="object-fit: cover;">
                </td>
                <td><?php echo $p['name']; ?></td>
                <td>
                    <span style="background: #e3f2fd; color: #1565c0; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500;">
                        <?php echo isset($p['category']) ? ucfirst($p['category']) : 'All'; ?>
                    </span>
                </td>
                <td>₹<?php echo $p['price']; ?></td>
                <td>
                    <a href="edit-product.php?id=<?php echo $p['id']; ?>" class="btn" style="padding: 6px 12px; font-size: 12px; margin-right: 5px;">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="delete-product.php?id=<?php echo $p['id']; ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;" onclick="return confirm('Delete this product?')">
                        <i class="fas fa-trash"></i> Delete
                    </a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</div> <!-- End of main-content -->
</body>
</html>
