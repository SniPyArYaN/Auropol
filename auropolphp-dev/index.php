<?php
// index.php
require_once "config/db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Auropol</title>
  <link rel="stylesheet" href="assets/css/globals.css">
</head>
<body>

<?php include "header.php"; ?>

<!-- ================= HERO SLIDER ================= -->
<div class="hero-slider-wrapper">

  <button class="hero-slider-nav-btn hero-slider-nav-left" onclick="heroPrev()">‹</button>

  <div class="hero-slider" id="heroSlider">
    <div class="hero-slider-track">

      <section class="hero-section her-sec11">
        <div class="hero-container">
          <h2 class="hero-category-title">
            Smarter Additives.<br>
            Smoother Processing.<br>
            Stronger <span style="color:#7fffdd">Performance.</span>
          </h2>
          <p class="hero-application-text">
            Advanced solutions for rubber & plastic applications.
          </p>
        </div>
      </section>

      <section class="hero-section her-sec1">
        <div class="hero-container">
          <h1 class="hero-title">
            Exceptional Quality, performance & sustainability
          </h1>
          <p class="hero-description">
            High-performance specialty chemicals for rubber and plastic industries.
          </p>
          <a href="enquiry.php" class="btn-primary">Enquire Now →</a>
        </div>
      </section>

      <section class="hero-section her-sec111">
        <div class="hero-container">
          <h1 class="hero-title">Sustainability & ESG</h1>
          <p class="hero-description">
            Building responsible, compliant, future-ready solutions.
          </p>
        </div>
      </section>

    </div>
  </div>

  <button class="hero-slider-nav-btn hero-slider-nav-right" onclick="heroNext()">›</button>
</div>

<!-- ================= PRODUCTS ================= -->
<section class="products-slider-section">
  <h2 class="products-slider-title">
    Specialty Rubber Chemicals and Plastic Additives
  </h2>

  <div class="products-slider">

<?php
$sql = "SELECT slug, name, image FROM products LIMIT 15";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
?>
    <a href="product.php?slug=<?= $row['slug']; ?>" class="product-card">
      <div class="product-card-imagess">
        <img src="<?= $row['image']; ?>" alt="<?= htmlspecialchars($row['name']); ?>">
      </div>
      <p class="product-card-name"><?= htmlspecialchars($row['name']); ?></p>
    </a>
<?php } ?>

  </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="about-section">
  <div class="about_sect">
    <div class="about-image-container">
      <div class="about-overlay">
        <p>
          Auropol is a leading manufacturer of specialty chemicals for rubber
          and plastic industries.
        </p>
        <a href="about.php" class="btn-know-more">Know More →</a>
      </div>
    </div>

    <div class="about-content-panel">
      <h2>The ultimate source for specialty chemicals</h2>
    </div>
  </div>
</section>

<?php include "footer.php"; ?>

<script src="assets/js/sliders.js"></script>
</body>
</html>
