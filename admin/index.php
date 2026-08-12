<?php include 'db.php'; ?>
<?php include 'includes/header.php'; ?>

<main>
    <div class="card-grid">
        <div class="card">
            <div class="card-icon">
                <i class="fas fa-box-open"></i>
            </div>
            <div class="card-title">Total Products</div>
            <?php 
                $p_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
            ?>
            <div class="card-value"><?php echo $p_count; ?></div>
        </div>
        
        <div class="card">
            <div class="card-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="card-title">Active Offers</div>
             <?php 
                $o_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM offers"));
            ?>
            <div class="card-value"><?php echo $o_count; ?></div>
        </div>

        <div class="card">
            <div class="card-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="card-title">New Arrivals</div>
             <?php 
                $n_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM new_arrivals"));
            ?>
            <div class="card-value"><?php echo $n_count; ?></div>
        </div>
        
        <div class="card">
            <div class="card-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="card-title">Registered Students</div>
             <?php 
                $s_q = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM students");
                $s_count = $s_q ? (mysqli_fetch_assoc($s_q)['cnt'] ?? 0) : 0;
            ?>
            <div class="card-value"><?php echo $s_count; ?></div>
        </div>
    </div>
    
    <div class="card">
        <h3>Welcome to Garden Greens Admin Panel</h3>
        <p style="margin-top: 10px; color: #666;">Use the sidebar to manage your website content.</p>
    </div>
</main>

</div> <!-- End of main-content from header.php -->
</body>
</html>
