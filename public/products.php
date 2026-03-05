<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products | FashionHub</title>

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- SWIPER CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- REMIX ICONS (icons ke liye) -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav>
    <div class="logo">
        <a href="index.php" class="fh-logo">
            Fashion<span>Hub</span>
        </a>
    </div>

    <ul class="menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="collection.php">Collection</a></li>
        <li><a href="products.php" class="active">Products</a></li>
        <li><a href="best-selling.php">Best Sellers</a></li>
        <li><a href="blogs.php">Blogs</a></li>
    </ul>

    <div class="bars">
        <i class="ri-menu-2-fill"></i>
    </div>
</nav>

<!-- ================= CATEGORIES SLIDER ================= -->
<section class="categorys" id="collection">
    <div class="headings">
        <h2>Our Exclusive Collections</h2>
        <h1>Shop By Categories</h1>
    </div>

    <div class="swiper categorySwiper">
        <div class="swiper-wrapper">

            <!-- Men -->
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


            <!-- Women -->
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

            <!-- Accessories -->
            <div class="swiper-slide">
                <a href="accessories.php" class="category-link">
                <div class="category_slide">
                    <div class="category_img">
                        <img src="assets/Images/accessories.webp" alt="Accessories">
                    </div>
                    <h2>Accessories</h2>
                </div>
            </div>

            <!-- Outerwear -->
            <div class="swiper-slide">
                <a href="outerwear.php" class="category-link">
                <div class="category_slide">
                    <div class="category_img">
                        <img src="assets/Images/outerwear.jpg" alt="Outerwear">
                    </div>
                    <h2>Outerwear</h2>
                </div>
            </div>

            <!-- Shoes -->
            <div class="swiper-slide">
                <a href="shoes.php" class="category-link">
                <div class="category_slide">
                    <div class="category_img">
                        <img src="assets/Images/shoes.jpg" alt="Shoes">
                    </div>
                    <h2>Shoes</h2>
                </div>
            </div>

            <!-- Glasses -->
            <div class="swiper-slide">
                <a href="glasses.php" class="category-link">
                <div class="category_slide">
                    <div class="category_img">
                        <img src="assets/Images/glasses.jpg" alt="Glasses">
                    </div>
                    <h2>Glasses</h2>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= PRODUCTS ================= -->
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

        <div class="product_card mix category-b">
            <i class="ri-heart-line like_icon"></i>
            <div class="product_img">
                <button class="shop_btn"><i class="ri-add-line"></i> Quickshop</button>
                <img src="assets/Images/product-2.jpg">
                <img src="assets/Images/product-10.jpg" class="sec_product">
            </div>
            <p>The Gentleman's Choice</p>
            <h2>Oxford Shirt</h2>
            <span>₹2500</span>
        </div>

            <div class="product_card mix category-b">
                <i class="ri-heart-line like_icon"></i>
                <div class="product_img">
                    <button class="shop_btn"><i class="ri-add-line"></i> Quickshop</button>
                    <img src="assets/Images/product-3.jpg" alt="Leather Biker Jacket">
                    <img src="assets/Images/product-12.jpg" alt="" class="sec_product">
                </div>
                <p>Rebel Rider</p>
                <h2>Leather Biker Jacket</h2>
                <span>₹2999</span>
            </div>  
                   <!-- product 6 -->
            <div class="product_card mix category-a category-b">
                <i class="ri-heart-line like_icon"></i>
                <div class="product_img">
                    <button class="shop_btn"><i class="ri-add-line"></i> Quickshop</button>
                    <img src="assets/Images/product-6.jpg" alt="Cozy Knit Sweater">
                    <img src="assets/Images/product-9.jpg" alt="" class="sec_product">
                </div>
                <p>Cozy Knits Co</p>
                <h2>Cozy Knit Sweater</h2>
                <span>₹2500</span>
            </div>
            <!-- product 7 -->
            <div class="product_card mix category-a">
                <i class="ri-heart-line like_icon"></i>
                <div class="product_img">
                    <button class="shop_btn"><i class="ri-add-line"></i> Quickshop</button>
                    <img src="assets/Images/product-7.jpg" alt="Boho Floral Maxi Dress">
                    <img src="assets/Images/product-5.jpg" alt="" class="sec_product">
                </div>
                <p>Bohemian Bliss</p>
                <h2>Boho Floral Maxi Dress</h2>
                <span>₹3999</span>
            </div>           

        <!-- baaki products same pattern me add kar sakti ho -->

    </div>
</section>

<!-- ================= FOOTER ================= -->
<?php include("../includes/footer.php"); ?>

<!-- ================= SCRIPTS ================= -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/mixitup@3/dist/mixitup.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>
