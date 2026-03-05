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

    <!-- ROSYZ CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
        <!-- Remix icon  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
    <!-- Swiper Slider CSS  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.css">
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
                        <h1>Unleash the Latest Trends with Rosyz.</h1>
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
                        <h2>Discover the Latest Trands</h2>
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
                <!-- Category 2 -->
                <div class="swiper-slide">
                    <a href="women.php" class="category-link">
                    <div class="category_slide">
                        <div class="category_img">
                            <img src="../public/assets/Images/women.jpg" alt="">
                        </div>
                        <h2>Women</h2>
                    </div>
                </div>
                <!-- Category 3 -->
                <div class="swiper-slide">
                    <a href="accessories.php" class="category-link">
                    <div class="category_slide">
                        <div class="category_img">
                            <img src="../public/assets/Images/accessories.webp" alt="">
                        </div>
                        <h2>Accessories</h2>
                    </div>
                </div>
                <!-- Category 4 -->
                <div class="swiper-slide">
                    <a href="outerwear.php" class="category-link">
                    <div class="category_slide">
                        <div class="category_img">
                            <img src="../public/assets/Images/outerwear.jpg" alt="">
                        </div>
                        <h2>Outerwear</h2>
                    </div>
                </div>
                <!-- Category 5 -->
                <div class="swiper-slide">
                    <a href="shoes.php" class="category-link">
                    <div class="category_slide">
                        <div class="category_img">
                            <img src="../public/assets/Images/shoes.jpg" alt="">
                        </div>
                        <h2>Shoes</h2>
                    </div>
                </div>
                <!-- Category 6 -->
                <div class="swiper-slide">
                    <a href="glasses.php" class="category-link">
                    <div class="category_slide">
                        <div class="category_img">
                            <img src="../public/assets/Images/glasses.jpg" alt="">
                        </div>
                        <h2>Glasses</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>  

        <!-- FASHION  -->
    <section class="fashion">
        <div class="fashion_row">
            <h2>Seasonal Style Sensations</h2>
            <h1>Unwrap the Hottest Trends of the Yea</h1>
            <p>Get ready for a wardrobe makeover like no other.</p>
            <a href="#">VIEW MORE</a>
        </div>
        <div class="fashion_row">
            <h2>Elevate Your Style Game</h2>
            <h1>Discover the Latest in Fashion</h1>
            <p>Unleash your inner fashionista with Rosyz.</p>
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
                            <button class="shop_btn" onclick="addToCart(<?php echo $product['id']; ?>)">
                                <i class="ri-add-line"></i> Quickshop
                            </button>
                            <img src="<?php echo htmlspecialchars($product['image_url'] ?? 'assets/Images/product-' . (($index % 8) + 1) . '.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <img src="<?php echo htmlspecialchars($product['image_url'] ?? 'assets/Images/product-' . ((($index + 1) % 8) + 1) . '.jpg'); ?>" alt="" class="sec_product">
                        </div>
                        <p><?php echo htmlspecialchars($product['category'] ?? 'Fashion Brand'); ?></p>
                        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                        <span>₹<?php echo number_format($product['price'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; padding: 40px;">No products available at moment.</p>
            <?php endif; ?>
        </div>
    </section>
    <!-- BANNER  -->
    <section class="banner">
        <div class="banner_content">
            <h2>Style Redefined</h2>
            <h1>Your Passport to Fashion <br> Elegance</h1>
            <p>Indulge in the art of fashion with Rosyz. Discover a world of sophistication and timeless elegance.</p>
            <button class="btn2">Discover Now</button>
        </div>
    </section>
    <!-- SELLING -->
    <section class="sellings" id="sellings">
        <div class="headings">
            <h2>Top Picks for Fashion-Forward Shoppers</h2>
            <h1>Our Best Sellings</h1>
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
                        <img src="../public/assets/Images/spring-1.jpg" alt="">
                        <div class="small_product">
                            <div class="SP_img">
                                <img src="../public/assets/Images/spring-1.jpg" alt="">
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
                        <img src="../public/assets/Images/spring-2.jpg" alt="">
                        <div class="small_product">
                            <div class="SP_img">
                                <img src="../public/assets/Images/spring-2.jpg" alt="">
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
                        <img src="../public/assets/Images/spring-3.jpg" alt="">
                        <div class="small_product">
                            <div class="SP_img">
                                <img src="../public/assets/Images/spring-3.jpg" alt="">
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
                        <img src="../public/assets/Images/spring-5.jpg" alt="">
                        <div class="small_product">
                            <div class="SP_img">
                                <img src="../public/assets/Images/spring-5.jpg" alt="">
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
                            <img src="../public/assets/Images/blog-1.jpg" alt="">
                        </div>
                        <div class="blog_content">
                            <div class="blog_head">
                                <p>By <span>Qodex Web</span> </p>
                                <p>November <span>06</span> <span>2024</span></p>
                            </div>
                            <h2>Fashion Forward Exploring Future Trends</h2>
                            <p>ANY, MEANING - IT DOESN'T MATTER WHAT COLOR OR PRINT IT IS. IT'LL WORK. Augue...</p>
                            <button class="btn2">READ MORE</button>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <!-- blog 2 -->
                    <div class="blog_card">
                        <div class="blog_img">
                            <img src="../public/assets/Images/blog-2.jpg" alt="">
                        </div>
                        <div class="blog_content">
                            <div class="blog_head">
                                <p>By <span>Qodex Web</span> </p>
                                <p>November <span>06</span> <span>2024</span></p>
                            </div>
                            <h2>Fashion Forward Exploring Future Trends</h2>
                            <p>ANY, MEANING - IT DOESN'T MATTER WHAT COLOR OR PRINT IT IS. IT'LL WORK. Augue...</p>
                            <button class="btn2">READ MORE</button>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <!-- blog 3 -->
                    <div class="blog_card">
                        <div class="blog_img">
                            <img src="../public/assets/Images/blog-3.jpg" alt="">
                        </div>
                        <div class="blog_content">
                            <div class="blog_head">
                                <p>By <span>Qodex Web</span> </p>
                                <p>November <span>06</span> <span>2024</span></p>
                            </div>
                            <h2>Fashion Forward Exploring Future Trends</h2>
                            <p>ANY, MEANING - IT DOESN'T MATTER WHAT COLOR OR PRINT IT IS. IT'LL WORK. Augue...</p>
                            <button class="btn2">READ MORE</button>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <!-- blog 4 -->
                    <div class="blog_card">
                        <div class="blog_img">
                            <img src="../public/assets/Images/blog-4.jpg" alt="">
                        </div>
                        <div class="blog_content">
                            <div class="blog_head">
                                <p>By <span>Qodex Web</span> </p>
                                <p>November <span>06</span> <span>2024</span></p>
                            </div>
                            <h2>Fashion Forward Exploring Future Trends</h2>
                            <p>ANY, MEANING - IT DOESN'T MATTER WHAT COLOR OR PRINT IT IS. IT'LL WORK. Augue...</p>
                            <button class="btn2">READ MORE</button>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <!-- blog 4 -->
                    <div class="blog_card">
                        <div class="blog_img">
                            <img src="../public/assets/Images/blog-5.jpg" alt="">
                        </div>
                        <div class="blog_content">
                            <div class="blog_head">
                                <p>By <span>Qodex Web</span> </p>
                                <p>November <span>06</span> <span>2024</span></p>
                            </div>
                            <h2>Fashion Forward Exploring Future Trends</h2>
                            <p>ANY, MEANING - IT DOESN'T MATTER WHAT COLOR OR PRINT IT IS. IT'LL WORK. Augue...</p>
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
</script>

<script src="assets/js/script.js"></script>
</body>
</html>
