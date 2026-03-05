<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Men Collection | FashionHub</title>

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- REMIX ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
</head>

<body>

<!-- ===== HEADER / NAVBAR ===== -->
<?php include("../includes/header.php"); ?>

<!-- ===== MEN PRODUCTS ===== -->
<section class="products">
    <div class="headings">
        <h2>Men's Collection</h2>
        <h1>Trending for Men</h1>
    </div>

    <div class="product_cards">

        <!-- Product 1 -->
        <div class="product_card">
            <i class="ri-heart-line like_icon"></i>
            <div class="product_img">
                <button class="shop_btn">
                    <i class="ri-add-line"></i> Quickshop
                </button>
                <img src="assets/Images/product-2.jpg">
                <img src="assets/Images/product-10.jpg" class="sec_product">
            </div>
            <p>The Gentleman's Choice</p>
            <h2>Classic Oxford Shirt</h2>
            <span>₹2500</span>
        </div>

        <!-- Product 2 -->
        <div class="product_card">
            <i class="ri-heart-line like_icon"></i>
            <div class="product_img">
                <button class="shop_btn">
                    <i class="ri-add-line"></i> Quickshop
                </button>
                <img src="assets/Images/product-3.jpg">
                <img src="assets/Images/product-12.jpg" class="sec_product">
            </div>
            <p>Rebel Rider</p>
            <h2>Leather Biker Jacket</h2>
            <span>₹2999</span>
        </div>

        <!-- Product 3 -->
        <div class="product_card">
            <i class="ri-heart-line like_icon"></i>
            <div class="product_img">
                <button class="shop_btn">
                    <i class="ri-add-line"></i> Quickshop
                </button>
                <img src="assets/Images/product-6.jpg">
                <img src="assets/Images/product-9.jpg" class="sec_product">
            </div>
            <p>Cozy Knits Co</p>
            <h2>Men Knit Sweater</h2>
            <span>₹2500</span>
        </div>

        <!-- Product 4 -->
        <div class="product_card">
            <i class="ri-heart-line like_icon"></i>
            <div class="product_img">
                <button class="shop_btn">
                    <i class="ri-add-line"></i> Quickshop
                </button>
                <img src="assets/Images/product-8.jpg">
                <img src="assets/Images/product-2.jpg" class="sec_product">
            </div>
            <p>ActiveLife Gear</p>
            <h2>Athletic Shorts</h2>
            <span>₹1599</span>
        </div>

    </div>
</section>

<!-- ===== FOOTER ===== -->
<?php include("../includes/footer.php"); ?>

<!-- MAIN JS -->
<script src="assets/js/script.js"></script>

</body>
</html>
