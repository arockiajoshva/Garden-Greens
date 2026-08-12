document.addEventListener('DOMContentLoaded', () => {
    // ========== MOBILE MENU TOGGLE ==========
    const mobileMenu = document.getElementById('mobile-menu');
    const navMenu = document.querySelector('.nav-menu');
    const navLinks = document.querySelectorAll('.nav-link');

    mobileMenu.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
        navMenu.classList.toggle('active');
    });

    // Close menu when clicking a link (except dropdown toggles)
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            // Check if this is a dropdown parent on mobile
            const parentItem = link.closest('.nav-item');
            const isDropdown = parentItem && parentItem.classList.contains('dropdown');
            const isMobile = window.innerWidth <= 768;

            if (isDropdown && isMobile) {
                e.preventDefault();
                // Toggle the dropdown
                parentItem.classList.toggle('active');

                // Close other dropdowns
                document.querySelectorAll('.nav-item.dropdown').forEach(item => {
                    if (item !== parentItem) {
                        item.classList.remove('active');
                    }
                });
            } else if (!isDropdown) {
                // Only close menu if not a dropdown parent
                mobileMenu.classList.remove('active');
                navMenu.classList.remove('active');
            }
        });
    });

    // Close dropdowns when clicking submenu items
    document.querySelectorAll('.dropdown-menu a').forEach(link => {
        link.addEventListener('click', (e) => {
            const parentItem = link.closest('.has-submenu');
            const isMobile = window.innerWidth <= 768;

            // Handle nested submenu on mobile
            if (parentItem && isMobile) {
                e.preventDefault();
                e.stopPropagation();

                // Toggle the nested submenu
                parentItem.classList.toggle('active');

                // Close other nested submenus
                document.querySelectorAll('.has-submenu').forEach(item => {
                    if (item !== parentItem) {
                        item.classList.remove('active');
                    }
                });
            } else if (!parentItem) {
                // Only close menu if not a nested submenu parent
                mobileMenu.classList.remove('active');
                navMenu.classList.remove('active');
                document.querySelectorAll('.nav-item.dropdown').forEach(item => {
                    item.classList.remove('active');
                });
            }
        });
    });

    // Close menu when clicking nested submenu items
    document.querySelectorAll('.dropdown-submenu a').forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.remove('active');
            navMenu.classList.remove('active');
            document.querySelectorAll('.nav-item.dropdown').forEach(item => {
                item.classList.remove('active');
            });
            document.querySelectorAll('.has-submenu').forEach(item => {
                item.classList.remove('active');
            });
        });
    });

    // ========== STICKY NAVBAR ==========
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('sticky');
        } else {
            navbar.classList.remove('sticky');
        }
    });

    // ========== HERO SLIDER ==========
    const slides = document.querySelectorAll('.slide');
    const dotsContainer = document.querySelector('.slider-dots');
    let currentSlide = 0;
    const slideInterval = 5000;

    // Create dots
    slides.forEach((_, index) => {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        if (index === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goToSlide(index));
        dotsContainer.appendChild(dot);
    });

    const dots = document.querySelectorAll('.dot');

    function goToSlide(n) {
        slides[currentSlide].classList.remove('active');
        dots[currentSlide].classList.remove('active');

        currentSlide = (n + slides.length) % slides.length;

        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
    }

    function nextSlide() {
        goToSlide(currentSlide + 1);
    }

    let slideTimer = setInterval(nextSlide, slideInterval);

    // Pause slider on hover
    const heroSection = document.querySelector('.hero');
    if (heroSection) {
        heroSection.addEventListener('mouseenter', () => clearInterval(slideTimer));
        heroSection.addEventListener('mouseleave', () => slideTimer = setInterval(nextSlide, slideInterval));
    }

    // ========== SCROLL ANIMATIONS ==========
    const observerOptions = {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px"
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const animatedElements = document.querySelectorAll('.fade-up, .slide-left, .fade-right, .fade-in');
    animatedElements.forEach(el => observer.observe(el));

    // ========== PRODUCT FILTERING ==========
    const filterBtns = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.products-grid .product-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            productCards.forEach(card => {
                if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                    card.classList.remove('hidden');
                    setTimeout(() => {
                        card.classList.remove('scale-out');
                    }, 50);
                } else {
                    card.classList.add('scale-out');
                    setTimeout(() => {
                        if (card.classList.contains('scale-out')) {
                            card.classList.add('hidden');
                        }
                    }, 500);
                }
            });
        });
    });

    // ========== SHOPPING CART FUNCTIONALITY ==========
    let cart = JSON.parse(localStorage.getItem('gardengreens_cart')) || [];

    function updateCartUI() {
        const cartCount = document.getElementById('cart-count');
        const cartItems = document.getElementById('cart-items');
        const cartTotal = document.getElementById('cart-total');

        // Update cart count badge
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        if (cartCount) {
            cartCount.textContent = totalItems;
            cartCount.style.display = totalItems > 0 ? 'flex' : 'none';
        }

        // Update cart items display
        if (cartItems) {
            if (cart.length === 0) {
                cartItems.innerHTML = '<p class="empty-cart">Your cart is empty</p>';
            } else {
                cartItems.innerHTML = cart.map(item => `
                    <div class="cart-item">
                        <img src="${item.image}" alt="${item.name}">
                        <div class="cart-item-details">
                            <h4>${item.name}</h4>
                            <p class="cart-item-price">₹${item.price}</p>
                            <div class="cart-item-quantity">
                                <button onclick="updateQuantity('${item.id}', -1)">-</button>
                                <span>${item.quantity}</span>
                                <button onclick="updateQuantity('${item.id}', 1)">+</button>
                            </div>
                        </div>
                        <button class="remove-item" onclick="removeFromCart('${item.id}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `).join('');
            }
        }

        // Update total
        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        if (cartTotal) {
            cartTotal.textContent = `₹${total.toFixed(2)}`;
        }

        // Save to localStorage
        localStorage.setItem('gardengreens_cart', JSON.stringify(cart));
    }

    // Add to cart function
    window.addToCart = function (productId, productName, productPrice, productImage) {
        const existingItem = cart.find(item => item.id === productId);

        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                id: productId,
                name: productName,
                price: parseFloat(productPrice),
                image: productImage,
                quantity: 1
            });
        }

        updateCartUI();
        showNotification('Product added to cart!');
    };

    // Update quantity
    window.updateQuantity = function (productId, change) {
        const item = cart.find(item => item.id === productId);
        if (item) {
            item.quantity += change;
            if (item.quantity <= 0) {
                removeFromCart(productId);
            } else {
                updateCartUI();
            }
        }
    };

    // Remove from cart
    window.removeFromCart = function (productId) {
        cart = cart.filter(item => item.id !== productId);
        updateCartUI();
        showNotification('Product removed from cart');
    };

    // Toggle cart sidebar
    window.toggleCart = function () {
        const cartSidebar = document.getElementById('cart-sidebar');
        cartSidebar.classList.toggle('active');
    };

    // Checkout via WhatsApp
    window.checkoutCart = function () {
        if (cart.length === 0) {
            showNotification('Your cart is empty!');
            return;
        }

        const phone = "918825454486";
        let message = "Hello! I'd like to order the following items:\n\n";

        cart.forEach((item, index) => {
            message += `${index + 1}. ${item.name}\n`;
            message += `   Quantity: ${item.quantity}\n`;
            message += `   Price: ₹${item.price} each\n`;
            message += `   Subtotal: ₹${(item.price * item.quantity).toFixed(2)}\n\n`;
        });

        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        message += `Total: ₹${total.toFixed(2)}`;

        const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
        window.open(url, '_blank');
    };

    // Initialize cart UI
    updateCartUI();

    // ========== PRODUCT SEARCH ==========
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');
    const allProducts = document.querySelectorAll('.product-card');

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase().trim();

            if (searchTerm === '') {
                searchResults.style.display = 'none';
                allProducts.forEach(card => {
                    card.style.display = '';
                });
                return;
            }

            // Filter products
            let foundProducts = [];
            allProducts.forEach(card => {
                const productName = card.querySelector('h3').textContent.toLowerCase();
                if (productName.includes(searchTerm)) {
                    foundProducts.push(card);
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });

            // Show search results count
            if (searchResults) {
                searchResults.innerHTML = `Found ${foundProducts.length} product(s)`;
                searchResults.style.display = 'block';
            }
        });
    }

    // ========== FAQ ACCORDION ==========
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');

            // Close all other FAQs
            faqItems.forEach(faq => faq.classList.remove('active'));

            // Toggle current FAQ
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });

    // ========== TESTIMONIALS SLIDER ==========
    const testimonialSlides = document.querySelectorAll('.testimonial-slide');
    let currentTestimonial = 0;

    function showTestimonial(index) {
        testimonialSlides.forEach((slide, i) => {
            slide.classList.remove('active');
            if (i === index) {
                slide.classList.add('active');
            }
        });
    }

    function nextTestimonial() {
        currentTestimonial = (currentTestimonial + 1) % testimonialSlides.length;
        showTestimonial(currentTestimonial);
    }

    if (testimonialSlides.length > 0) {
        setInterval(nextTestimonial, 6000);
    }

    // ========== NEWSLETTER SUBSCRIPTION ==========
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const emailInput = document.getElementById('newsletter-email');
            const email = emailInput.value.trim();

            if (!isValidEmail(email)) {
                showNotification('Please enter a valid email address', 'error');
                return;
            }

            try {
                const response = await fetch('newsletter-subscribe.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `email=${encodeURIComponent(email)}`
                });

                const data = await response.json();

                if (data.success) {
                    showNotification('Successfully subscribed to newsletter!', 'success');
                    emailInput.value = '';
                } else {
                    showNotification(data.message || 'Subscription failed', 'error');
                }
            } catch (error) {
                showNotification('An error occurred. Please try again.', 'error');
            }
        });
    }

    // ========== BACK TO TOP BUTTON ==========
    const backToTopBtn = document.getElementById('back-to-top');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTopBtn.classList.add('visible');
        } else {
            backToTopBtn.classList.remove('visible');
        }
    });

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // ========== UTILITY FUNCTIONS ==========
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    window.showNotification = function (message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
        `;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.classList.add('show');
        }, 100);

        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    };
});

// ========== LEGACY FUNCTIONS ==========
function sendmail() {
    window.location.href = "mailto:msindustriesoffcl@gmail.com";
}

function buyProduct(name, category, quantity, price) {
    const phone = "7448415820";
    const message = `
Hello Green Garden Enterprises,

Product Details:
• Name: ${name}
• Category: ${category}
• Quantity: ${quantity}
• Price: ${price}

I would like to place an order.
    `;
    const url = "https://wa.me/" + phone + "?text=" + encodeURIComponent(message);
    window.open(url, "_blank");
}
