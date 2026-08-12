<div class="sidebar">
    <div class="sidebar-header">
        <h2>Garden Greens</h2>
    </div>
    <div class="sidebar-menu">
        <ul>
            <li>
                <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="banner.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'banner.php' ? 'active' : ''; ?>">
                    <i class="fas fa-image"></i>
                    <span>Banners</span>
                </a>
            </li>
            <li>
                <a href="new_arrival.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'new_arrival.php' ? 'active' : ''; ?>">
                    <i class="fas fa-star"></i>
                    <span>New Arrivals</span>
                </a>
            </li>
            <li>
                <a href="product.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'product.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                </a>
            </li>
            <li>
                <a href="offers.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'offers.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i>
                    <span>Offers</span>
                </a>
            </li>
            <li>
                <a href="students.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'students.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-graduate"></i>
                    <span>Registered Students</span>
                </a>
            </li>
             <li>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
</div>
