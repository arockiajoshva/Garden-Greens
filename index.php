<?php include 'admin/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Garden Enterprises</title>
    <link rel="icon" type="image/png" href="assets/Images/favicon.jpeg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time() + 2; ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <a href="#" class="logo">Garden Greens Enterprises</a>
            <!-- Search Bar -->
            <!-- <div class="search-container">
                <div class="search-wrapper">
                    <input type="text" id="search-input" placeholder="Search products...">
                    <i class="fas fa-search search-icon"></i>
                </div>
                <div id="search-results"></div>
            </div> -->
            
            <!-- Shopping Cart Icon -->
           
            
            <div class="menu-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
            <ul class="nav-menu">
                <li class="nav-item"><a href="#home" class="nav-link">Home</a></li>

                <li class="nav-item"><a href="#new-arrivals" class="nav-link">New Arrivals</a></li>
                <li class="nav-item dropdown">
                    <a href="#products" class="nav-link">Products <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="#">Garden Fertilizers</a></li>
                        <li><a href="#">Plant Pestisides</a></li>
                        <li><a href="#">Planting Tools</a></li>
                        <li><a href="#">Gardening Tools</a></li>
                        <li><a href="Acadamin.php">Academic Resources</a></li>
                        <li class="has-submenu">
                            <a href="#">Gifting <i class="fas fa-chevron-right"></i></a>
                            <ul class="dropdown-submenu">
                                <li><a href="#products">Gift Hampers</a></li>
                                <li><a href="#products">Plant Gift Sets</a></li>
                                <li><a href="#products">Garden Tool Kits</a></li>
                                <li><a href="#products">Seasonal Gifts</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="#about" class="nav-link">Plant Care Plus</i></a>
                    <ul class="dropdown-menu">
                        <li><a href="#about">About Plant Care</a></li>
                        <li><a href="#faq">Plant Care FAQs</a></li>
                        <li><a href="mailto:msindustriesoffcl@gmail.com">Expert Consultation</a></li>
                        <li><a href="#products">Care Products</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
            </ul>
             <div class="cart-icon-wrapper" onclick="toggleCart()">
                <i class="fas fa-shopping-cart cart-icon"></i>
                <span id="cart-count" style="display: none;">0</span>
            </div>
        </div>
        
    </nav>

    <!-- Shopping Cart Sidebar -->
    <div id="cart-sidebar">
        <div class="cart-header">
            <h3><i class="fas fa-shopping-cart"></i> Your Cart</h3>
            <button class="close-cart" onclick="toggleCart()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="cart-items">
            <p class="empty-cart">Your cart is empty</p>
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cart-total">₹0.00</span>
            </div>
            <button class="checkout-btn" onclick="checkoutCart()">
                <i class="fab fa-whatsapp"></i> Checkout via WhatsApp
            </button>
        </div>
    </div>

    <!-- Hero Section (Dynamic Multi-Slide Banner) -->
    <section id="home" class="hero">
        <div class="slider-container">
            <?php
            // Fetch all banner slides
            $banner_q = mysqli_query($conn, "SELECT * FROM banner");
            $has_slides = false;
            $first = true;
            
            if(mysqli_num_rows($banner_q) > 0){
                while($slide = mysqli_fetch_assoc($banner_q)){
                    $active_class = $first ? 'active' : '';
                    $first = false;
                    $has_slides = true;
            ?>
            <div class="slide <?php echo $active_class; ?>">
                <img src="admin/uploads/banners/<?php echo $slide['image']; ?>" alt="Banner Slide">
                <div class="hero-content">
                    <!-- Optional: Add dynamic text fields to banner table later if needed -->
                </div>
            </div>
            <?php 
                } 
            }
            
            // Fallback if no slides exist
            if(!$has_slides){
            ?>
            <div class="slide active">
                <img src="assets/Images/remake.jpeg" alt="Default Banner">
                <div class="hero-content"></div>
            </div>
            <?php } ?>
        </div>
        <div class="slider-dots"></div>
    </section>

    <!-- Advertisement Banner (Dynamic Offers) -->
    <?php
        $offer_q = mysqli_query($conn, "SELECT * FROM offers ORDER BY id DESC LIMIT 1");
        $offer = mysqli_fetch_assoc($offer_q);
    ?>
    <?php if($offer){ ?>
    <section id="promo-banner" class="promo-banner fade-up" style="background-image: url('admin/uploads/offers/<?php echo $offer['image']; ?>'); background-size: cover; background-position: center;">
        <div class="banner-content">
            <h2><?php echo $offer['title']; ?></h2>
            <p>Limited time only.</p>
            <a href="#products" class="btn btn-white">Shop Now</a>
        </div>
    </section>
    <?php } else { ?>
    <section id="promo-banner" class="promo-banner fade-up">
        <div class="banner-content">
            <h2>Spring Sale is Live!</h2>
            <p>Get flat <strong>30% OFF</strong> on all indoor plants. Limited time only.</p>
            <a href="#products" class="btn btn-white">Shop Now</a>
        </div>
    </section>
    <?php } ?>

    <!-- New Arrivals Section (Dynamic) -->
    <section id="new-arrivals" class="section bg-light">
        <div class="container">
            <h2 class="section-title fade-up">New Arrivals</h2>
            <div class="new-arrivals-slider-wrapper fade-up">
                <div class="new-arrivals-container">
                    <?php
                        $new_arr_q = mysqli_query($conn, "SELECT * FROM new_arrivals ORDER BY id DESC LIMIT 6");
                        if(mysqli_num_rows($new_arr_q) > 0){
                            while($item = mysqli_fetch_assoc($new_arr_q)){
                    ?>
                    <div class="product-card">
                        <div class="product-img-box">
                            <img src="admin/uploads/new_arrivals/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                        </div>
                        <div class="product-info">
                            <h3><?php echo $item['name']; ?></h3>
                            <p class="price">₹<?php echo $item['price']; ?></p>
                            <?php 
                            if(isset($item['product_link']) && !empty($item['product_link'])){
                                $buy_link = $item['product_link'];
                            } else {
                                $buy_link = "https://wa.me/918825454486?text=I want to buy *" . $item['name'] . "*.%0aImage: " . 'http://' . $_SERVER['HTTP_HOST'] . '/gardengreens/admin/uploads/new_arrivals/' . $item['image'];
                            }
                            ?>
                            <div class="product-buttons">
                                <button class="add-to-cart-btn" onclick="addToCart('new-<?php echo $item['id']; ?>', '<?php echo addslashes($item['name']); ?>', '<?php echo $item['price']; ?>', 'admin/uploads/new_arrivals/<?php echo $item['image']; ?>')">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                                <button class="btn btn-sm" onclick="window.open('<?php echo $buy_link; ?>')">
                                    <i class="fab fa-whatsapp"></i> Buy Now
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                            echo "<p>No new arrivals yet.</p>";
                        }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Products List Section (Dynamic with Categories) -->
    <section id="products" class="section">
        <div class="container">
            <h2 class="section-title fade-up">Our Products</h2>
            <div class="filter-container fade-up">
                <button class="filter-btn active" data-filter="all">All Products</button>
                <button class="filter-btn" data-filter="fertilizer">Fertilizer</button>
                <button class="filter-btn" data-filter="tools">Garden Tools</button>
            </div>
            <div class="products-grid">
                <?php
                    // Fetch Products
                    $prod_q = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                    
                    if(mysqli_num_rows($prod_q) > 0){
                        while($prod = mysqli_fetch_assoc($prod_q)){
                            // Use 'fertilizer' or 'tools' or 'other' from DB
                            // Default to 'all' if empty
                            $cat = isset($prod['category']) ? $prod['category'] : 'all';
                ?>
                <div class="product-card fade-up" data-category="<?php echo $cat; ?>">
                    <div class="product-img-box">
                        <img src="admin/uploads/products/<?php echo $prod['image']; ?>" alt="<?php echo $prod['name']; ?>">
                    </div>
                    <div class="product-info">
                        <h3><?php echo $prod['name']; ?></h3>
                        <p class="price">₹<?php echo $prod['price']; ?></p>
                            <?php 
                            if(isset($prod['product_link']) && !empty($prod['product_link'])){
                                $buy_link = $prod['product_link'];
                            } else {
                                $buy_link = "https://wa.me/918825454486?text=I want to buy *" . $prod['name'] . "*.%0aImage: " . 'http://' . $_SERVER['HTTP_HOST'] . '/gardengreens/admin/uploads/products/' . $prod['image'];
                            }
                            ?>
                            <div class="product-buttons">
                                <button class="add-to-cart-btn" onclick="addToCart('prod-<?php echo $prod['id']; ?>', '<?php echo addslashes($prod['name']); ?>', '<?php echo $prod['price']; ?>', 'admin/uploads/products/<?php echo $prod['image']; ?>')">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                                <button class="btn btn-sm" onclick="window.open('<?php echo $buy_link; ?>')">
                                    <i class="fab fa-whatsapp"></i> Buy Now
                                </button>
                            </div>
                    </div>
                </div>
                <?php 
                        }
                    } else { 
                ?>
                   <p>No products added yet.</p>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section bg-gradient">
        <h2 class="section-title fade-up">Founder Desk</h2>
        <div class="container about-container">
            <div class="about-image slide-left">
                <img src="assets/Images/ceo.jpeg" alt="About Us" class="profile-img">
            </div>
            <div class="about-text fade-right">
                <h2>Mr. MS Vigneswaran<br>

                    Founder & CEO, Garden Greens Enterprises<br>

                   <i>(A Division of MS GROUP OF INDUSTRIES)</i></h2>
                <p>Our founder and CEO of Garden Greens Enterprises,he starts a mission-driven business focused on sustainable, healthy food and green living under the broader MS Group of Industries umbrella. He envisions Garden Greens Enterprises as a leader in bringing fresh, nutritious, and environmentally responsible produce to communities, committed to fostering wellness and ecological balance through every product and service the company offers.
 His mission blends a passion for quality and innovation with a deep commitment to sustainability — striving to cultivate trusted relationships with farmers, customers, and partners while promoting responsible farming practices, reducing environmental impact, and enhancing access to wholesome greens and garden solutions for all.
 This vision and mission guide the company’s efforts to grow not just produce, but a healthier future for people and the planet alike.</p>
                <p><i>Our vision is to create a greener, more sustainable world, one garden at a time.</i></p>
                <a href="mailto:msindustriesoffcl@gmail.com" class="btn btn-outline">Contact Us</a>
            </div>
        </div>
    </section>


   

    <!-- FAQ Section -->
    <section class="faq-section fade-up">
        <div class="container">
            <h2 id="section-tittle">Frequently Asked Questions</h2>
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What types of products do you offer?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        We offer a wide range of garden products including organic fertilizers, plant pesticides, gardening tools, planting equipment, and garden accessories. All our products are carefully selected to ensure quality and effectiveness.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do you provide delivery services?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Yes, we provide delivery services across major cities. Delivery charges may vary based on your location. Contact us via WhatsApp for specific delivery information for your area.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Are your fertilizers organic?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Yes, we specialize in organic and eco-friendly fertilizers that are safe for your plants, soil, and the environment. We also offer conventional options for specific needs.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <span>How can I place an order?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        You can place an order directly through our website by clicking the "Buy Now" button on any product, which will connect you to our WhatsApp for easy ordering. You can also add items to your cart and checkout all at once.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do you offer gardening consultation?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Yes! Our team of experts is available to provide gardening advice and product recommendations. Feel free to contact us via email or WhatsApp with your queries.
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <footer id="contact" class="footer fade-in">
        <div class="container footer-content">
            <div class="footer-section">
                <h3>Green Gardens</h3>
                <p>Your partner in growth.</p>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <p>Email: msindustriesoffcl@gmail.com</p>
                <p>Phone: 7448415820</p>
            </div>
            <div class="footer-section social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="https://www.linkedin.com/company/garden-greens-enterprises/"><i
                        class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Green Garden Enterprises. All rights reserved.</p>
            <p id="designed">Designed By <a href="https://aligosoft.com/">Aligosoft</a></p>

        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>

</html>