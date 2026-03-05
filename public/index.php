<?php
// Start session and include database configuration
session_start();
require_once __DIR__ . '/../config/db.php';

// Get featured products from database
$featuredProducts = fetchAll("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT 8");
$newArrivals = fetchAll("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT 4");
$bestSellers = fetchAll("SELECT * FROM products WHERE status = 'active' ORDER BY RAND() LIMIT 3");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FashionHub</title>

    <!-- FashionHub CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=2">
    <!-- Remix icon  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

</head>
<body>

<?php include("../includes/header.php"); ?>

<!-- HERO SLIDER -->
   <!-- HERO HEADER  -->
    <div class="swiper heroSwiper" id="home">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <!-- Hero slide 1 -->
                <div class="hero_header">
                    <div class="hero_content">
                        <h2>Discover Your Style</h2>
                        <h1>Unleash the Latest Trends with FashionHub.</h1>
                        <p>Step into the world of fashion and redefine your wardrobe
                            <br> with our exclusive collection.
                        </p>
                        <button> <a href="#products" style="color: white;">Shop Now <i class="ri-arrow-right-line"></i></a> </button>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <!-- Hero slide 2 -->
                <div class="hero_header hero_header2">
                    <div class="hero_content hero_content2">
                        <h2>Discover the Latest Trends</h2>
                        <h1>Elevate Your Style with Our New Collection</h1>
                        <p>Get ready to turn heads with our exclusive fashion line.
                            <br> Explore the season's hottest trends.
                        </p>
                        <button> <a href="#products" style="color: white;">Shop Now <i class="ri-arrow-right-line"></i></a> </button>
                    </div>
                </div>
            </div>
        </div>
    </div>    
  
<!-- CATEGORY SLIDER -->
     <!-- CATEGORYS -->
    <section class="categorys" id="collection">
        <div class="headings">
            <h2>Our Exclusive Collections</h2>
            <h1>Shop By Categories</h1>
        </div>
        <div class="swiper categorySwiper">
            <div class="swiper-wrapper">
                <!-- Category 1 -->
                <div class="swiper-slide">
                    <a href="men.php" class="category-link">
                       <div class="category_slide">
                          <div class="category_img">
                              <img src="assets/Images/men.jpg" alt="Men">
                           </div>
                           <h2>Men</h2>
                        </div>
                    </a>
               </div>
                <div class="swiper-slide">
                    <a href="women.php" class="category-link">
                    <div class="category_slide">
                        <div class="category_img">
                            <img src="assets/Images/women.jpg" alt="Women">
                        </div>
                        <h2>Women</h2>
                    </div>
                    </a>
                </div>
                <div class="swiper-slide">
                    <a href="accessories.php" class="category-link">
                    <div class="category_slide">
                        <div class="category_img">
                            <img src="assets/Images/accessories.webp" alt="Accessories">
                        </div>
                        <h2>Accessories</h2>
                    </div>
                    </a>
                </div>
                <div class="swiper-slide">
                    <a href="outerwear.php" class="category-link">
                    <div class="category_slide">
                        <div class="category_img">
                            <img src="assets/Images/outerwear.jpg" alt="Outerwear">
                        </div>
                        <h2>Outerwear</h2>
                    </div>
                    </a>
                </div>
                <div class="swiper-slide">
                    <a href="shoes.php" class="category-link">
                    <div class="category_slide">
                        <div class="category_img">
                            <img src="assets/Images/shoes.jpg" alt="Shoes">
                        </div>
                        <h2>Shoes</h2>
                    </div>
                    </a>
                </div>
                <div class="swiper-slide">
                    <a href="glasses.php" class="category-link">
                    <div class="category_slide">
                        <div class="category_img">
                            <img src="assets/Images/glasses.jpg" alt="Glasses">
                        </div>
                        <h2>Glasses</h2>
                    </div>
                    </a>
                </div>
            </div>
        </div>
    </section>  

        <!-- FASHION  -->
    <section class="fashion">
        <div class="fashion_row">
            <h2>Seasonal Style Sensations</h2>
            <h1>Unwrap the Hottest Trends of the Year</h1>
            <p>Get ready for a wardrobe makeover like no other.</p>
            <a href="#">VIEW MORE</a>
        </div>
        <div class="fashion_row">
            <h2>Elevate Your Style Game</h2>
            <h1>Discover the Latest in Fashion</h1>
            <p>Unleash your inner fashionista with FashionHub.</p>
            <a href="#">VIEW MORE</a>
        </div>
    </section>  
        <!-- PRODUCTS  -->
    <section class="products" id="products">
        <div class="headings">
            <h2>Stay Ahead of the Fashion Curve</h2>
            <h1>Trending Products</h1>
        </div>
        <div class="products_category">
            <button data-filter="all">Featured</button>
            <button data-filter=".category-a">New Arrival</button>
            <button data-filter=".category-b">Best Seller</button>
        </div>
        <div class="product_cards">
            <?php if (count($featuredProducts) > 0): ?>
                <?php foreach ($featuredProducts as $index => $product): ?>
                    <div class="product_card mix category-a category-b">
                        <i class="ri-heart-line like_icon"></i>
                        <div class="product_img">
                            <button class="shop_btn" onclick="quickBuy(<?php echo $product['id']; ?>)">
                                <i class="ri-bolt-line"></i> Quick Buy
                            </button>
                            <a href="product-details.php?id=<?php echo $product['id']; ?>" class="product-link">
                                <?php if ($product['image']): ?>
                                    <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="" class="sec_product">
                                <?php else: ?>
                                    <img src="assets/Images/product-<?php echo (($index % 8) + 1); ?>.jpg" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <img src="assets/Images/product-<?php echo ((($index + 1) % 8) + 1); ?>.jpg" alt="" class="sec_product">
                                <?php endif; ?>
                            </a>
                        </div>
                        <p><?php echo htmlspecialchars($product['category'] ?? 'Fashion Brand'); ?></p>
                        <h2><a href="product-details.php?id=<?php echo $product['id']; ?>" class="product-name-link"><?php echo htmlspecialchars($product['name']); ?></a></h2>
                        <span>₹<?php echo number_format($product['price'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; padding: 40px;">No products available at the moment.</p>
            <?php endif; ?>
        </div>
    </section>
    <!-- BANNER  -->
    <section class="banner">
        <div class="banner_content">
            <h2>Style Redefined</h2>
            <h1>Your Passport to Fashion <br> Elegance</h1>
            <p>Indulge in the art of fashion with FashionHub. Discover a world of sophistication and timeless elegance.</p>
            <button class="btn2">Discover Now</button>
        </div>
    </section>
    <!-- SELLING -->
    <section class="sellings" id="sellings">
        <div class="headings">
            <h2>Top Picks for Fashion-Forward Shoppers</h2>
            <h1>Our Best Sellers</h1>
        </div>

        <div class="product_cards best_products">
            <?php if (count($bestSellers) > 0): ?>
                <?php foreach ($bestSellers as $index => $product): ?>
                    <div class="product_card mix category-b category-a">
                        <i class="ri-heart-line like_icon"></i>
                        <div class="product_img">
                            <button class="shop_btn" onclick="addToCart(<?php echo $product['id']; ?>)">
                                <i class="ri-add-line"></i> Quickshop
                            </button>
                            <img src="<?php echo htmlspecialchars($product['image_url'] ?? 'assets/Images/product-' . (($index % 8) + 4) . '.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <img src="<?php echo htmlspecialchars($product['image_url'] ?? 'assets/Images/product-' . ((($index + 1) % 8) + 4) . '.jpg'); ?>" alt="" class="sec_product">
                        </div>
                        <p><?php echo htmlspecialchars($product['category'] ?? 'Fashion Brand'); ?></p>
                        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                        <span>₹<?php echo number_format($product['price'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; padding: 40px;">No best selling products available.</p>
            <?php endif; ?>
        </div>
    </section>
    <!-- SPRING COLLECTION -->
    <section class="spring_collections">
        <div class="headings">
            <h2>Blossom into Style: Our Spring Fashion Picks</h2>
            <h1>The Spring Collection</h1>
        </div>
        <div class="swiper collectionSwiper">
            <div class="swiper-wrapper">
                <!-- slide 1 -->
                <div class="swiper-slide">
                    <div class="collections_img">
                        <i class="ri-add-large-line icon" id="toggle_icon"></i>
                        <img src="assets/Images/spring-1.jpg" alt="Spring Collection">
                        <div class="small_product">
                            <div class="SP_img">
                                <img src="assets/Images/spring-1.jpg" alt="Elegant Evening Gown">
                            </div>
                            <div class="SP_content">
                                <p>Chic Couture</p>
                                <h2>Elegant Evening Gown</h2>
                                <span>₹2500</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- slide 2 -->
                <div class="swiper-slide">
                    <div class="collections_img">
                        <i class="ri-add-large-line icon toggle_icon2" id="toggle_icon"></i>
                        <img src="assets/Images/spring-2.jpg" alt="Spring Collection">
                        <div class="small_product">
                            <div class="SP_img">
                                <img src="assets/Images/spring-2.jpg" alt="Cozy Knit Sweater">
                            </div>
                            <div class="SP_content">
                                <p>Cozy Knits Co</p>
                                <h2>Cozy Knit Sweater</h2>
                                <span>₹2200</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- slide 3 -->
                <div class="swiper-slide">
                    <div class="collections_img">
                        <i class="ri-add-large-line icon toggle_icon3" id="toggle_icon"></i>
                        <img src="assets/Images/spring-3.jpg" alt="Spring Collection">
                        <div class="small_product">
                            <div class="SP_img">
                                <img src="assets/Images/spring-3.jpg" alt="Denim Skinny Jeans">
                            </div>
                            <div class="SP_content">
                                <p>Denim Delight</p>
                                <h2>Denim Skinny Jeans</h2>
                                <span>₹2400</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- slide 4 -->
                <div class="swiper-slide">
                    <div class="collections_img">
                        <i class="ri-add-large-line icon toggle_icon4" id="toggle_icon"></i>
                        <img src="assets/Images/spring-5.jpg" alt="Spring Collection">
                        <div class="small_product">
                            <div class="SP_img">
                                <img src="assets/Images/spring-5.jpg" alt="Luxury Silk Scarf">
                            </div>
                            <div class="SP_content">
                                <p>Silk Elegance</p>
                                <h2>Luxury Silk Scarf</h2>
                                <span>₹2600</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- BLOGS  -->
    <section class="blogs" id="blogs">
        <div class="headings">
            <h2>Explore Our Latest Fashion Insights</h2>
            <h1>Blog posts</h1>
        </div>

        <div class="swiper blogSwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <!-- blog 1 -->
                    <div class="blog_card">
                        <div class="blog_img">
                            <img src="assets/Images/blog-1.jpg" alt="Fashion Trends">
                        </div>
                        <div class="blog_content">
                            <div class="blog_head">
                                <p>By <span>Qodex Web</span> </p>
                                <p>November <span>06</span> <span>2024</span></p>
                            </div>
                            <h2>Fashion Forward Exploring Future Trends</h2>
                            <p>Explore the cutting-edge styles that are defining the future of fashion this season...</p>
                            <button class="btn2">READ MORE</button>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <!-- blog 2 -->
                    <div class="blog_card">
                        <div class="blog_img">
                            <img src="assets/Images/blog-2.jpg" alt="Street Style Guide">
                        </div>
                        <div class="blog_content">
                            <div class="blog_head">
                                <p>By <span>Qodex Web</span> </p>
                                <p>November <span>06</span> <span>2024</span></p>
                            </div>
                            <h2>Street Style Secrets From Fashion Capitals</h2>
                            <p>Discover how top influencers and designers are shaping everyday style across the globe...</p>
                            <button class="btn2">READ MORE</button>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <!-- blog 3 -->
                    <div class="blog_card">
                        <div class="blog_img">
                            <img src="assets/Images/blog-3.jpg" alt="Sustainable Fashion">
                        </div>
                        <div class="blog_content">
                            <div class="blog_head">
                                <p>By <span>Qodex Web</span> </p>
                                <p>November <span>06</span> <span>2024</span></p>
                            </div>
                            <h2>Sustainable Fashion: Style With Purpose</h2>
                            <p>Learn how conscious fashion choices can make a positive impact without compromising on style...</p>
                            <button class="btn2">READ MORE</button>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <!-- blog 4 -->
                    <div class="blog_card">
                        <div class="blog_img">
                            <img src="assets/Images/blog-4.jpg" alt="Wardrobe Essentials">
                        </div>
                        <div class="blog_content">
                            <div class="blog_head">
                                <p>By <span>Qodex Web</span> </p>
                                <p>November <span>06</span> <span>2024</span></p>
                            </div>
                            <h2>10 Wardrobe Essentials Every Fashionista Needs</h2>
                            <p>Build your perfect capsule wardrobe with these timeless staples that never go out of style...</p>
                            <button class="btn2">READ MORE</button>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <!-- blog 4 -->
                    <div class="blog_card">
                        <div class="blog_img">
                            <img src="assets/Images/blog-5.jpg" alt="Color Trends">
                        </div>
                        <div class="blog_content">
                            <div class="blog_head">
                                <p>By <span>Qodex Web</span> </p>
                                <p>November <span>06</span> <span>2024</span></p>
                            </div>
                            <h2>Color Trends That Will Dominate This Season</h2>
                            <p>From bold pastels to rich earth tones, here are the colors you need in your wardrobe right now...</p>
                            <button class="btn2">READ MORE</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


<?php include("../includes/footer.php"); ?>

<script>
// Cart functionality
function addToCart(productId) {
    // Add to cart via AJAX or form submission
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'cart.php';
    form.style.display = 'none';
    
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'product_id';
    input.value = productId;
    
    const qtyInput = document.createElement('input');
    qtyInput.type = 'hidden';
    qtyInput.name = 'quantity';
    qtyInput.value = 1;
    
    form.appendChild(input);
    form.appendChild(qtyInput);
    document.body.appendChild(form);
    form.submit();
}

// Initialize cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});

function updateCartCount() {
    fetch('cart.php?action=count')
        .then(response => response.json())
        .then(data => {
            const cartCountElements = document.querySelectorAll('.cart-count');
            cartCountElements.forEach(element => {
                element.textContent = data.count || 0;
            });
        })
        .catch(error => console.error('Error updating cart count:', error));
}

function viewProduct(productId) {
    // Redirect to product details page
    window.location.href = 'product-details.php?id=' + productId;
}

function quickBuy(productId) {
    // Quick buy - add to cart and go to checkout
    fetch('cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `add_to_cart=1&product_id=${productId}&quantity=1`
    }).then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = 'checkout.php';
        } else {
            alert('Failed to add product to cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding product to cart');
    });
}

function addToWishlist(productId) {
    // Add to wishlist functionality
    if (!localStorage.getItem('wishlist')) {
        localStorage.setItem('wishlist', JSON.stringify([]));
    }
    
    let wishlist = JSON.parse(localStorage.getItem('wishlist'));
    if (!wishlist.includes(productId)) {
        wishlist.push(productId);
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        alert('Product added to wishlist!');
    } else {
        alert('Product already in wishlist!');
    }
}
</script>

<script src="assets/js/script.js"></script>
</body>
</html>
