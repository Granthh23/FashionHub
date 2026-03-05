<!-- Swiper JS (FIRST) -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Your JS (SECOND) -->
<script src="assets/js/script.js"></script>
              
<footer style="
  background:#111;
  color:#ccc;
  padding:60px 0 0;
  font-family:Poppins, Arial, sans-serif;
">
  <div style="
    width:90%;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px,1fr));
    gap:40px;
  ">

    <!-- BRAND -->
    <div>
      <h2 style="color:#fff;font-size:2rem;margin-bottom:15px;">
        FashionHub
      </h2>
      <p style="font-size:0.95rem;line-height:1.6;">
        Discover the latest fashion trends with FashionHub.
        Quality styles curated just for you.
      </p>
    </div>

    <!-- QUICK LINKS -->
    <div>
      <h3 style="color:#fff;margin-bottom:15px;">Quick Links</h3>
      <ul style="list-style:none;padding:0;margin:0;">
        <li style="margin-bottom:10px;">
          <a href="index.php" style="color:#ccc;text-decoration:none;">Home</a>
        </li>
        <li style="margin-bottom:10px;">
          <a href="products.php" style="color:#ccc;text-decoration:none;">Products</a>
        </li>
        <li style="margin-bottom:10px;">
          <a href="blogs.php" style="color:#ccc;text-decoration:none;">Blogs</a>
        </li>
        <li style="margin-bottom:10px;">
          <a href="cart.php" style="color:#ccc;text-decoration:none;">Cart</a>
        </li>
      </ul>
    </div>

    <!-- CUSTOMER CARE -->
    <div>
      <h3 style="color:#fff;margin-bottom:15px;">Customer Care</h3>
      <ul style="list-style:none;padding:0;margin:0;">
        <li style="margin-bottom:10px;">Help Center</li>
        <li style="margin-bottom:10px;">Returns</li>
        <li style="margin-bottom:10px;">Privacy Policy</li>
        <li style="margin-bottom:10px;">Terms & Conditions</li>
      </ul>
    </div>

    <!-- CONTACT -->
    <div>
      <h3 style="color:#fff;margin-bottom:15px;">Contact</h3>
      <p style="font-size:0.95rem;">Email: support@fashionhub.com</p>
      <p style="font-size:0.95rem;">Phone: +91 98765 43210</p>
    </div>

  </div>

  <!-- BOTTOM -->
  <div style="
    border-top:1px solid #222;
    margin-top:40px;
    padding:15px 0;
    text-align:center;
    font-size:0.9rem;
    color:#888;
  ">
    © <?php echo date("Y"); ?> FashionHub. All Rights Reserved.
  </div>
</footer>
