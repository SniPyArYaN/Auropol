<?php
// includes/products-content.php

require_once __DIR__ . '/../config/db.php';

// Read category from URL
$category = isset($_GET['category']) && $_GET['category'] === 'plastic'
    ? 'plastic'
    : 'rubber';

// Page title & description
if ($category === 'plastic') {
    $title = 'Plastic Additives';
    $description = "Auropol's plastic additives are designed to enhance the performance, processing, and quality of plastic products across various applications. Our comprehensive range includes process aids, antiblock additives, dispersing agents, flame retardants, and more, engineered to improve efficiency, durability, and functionality in plastic manufacturing.";
} else {
    $title = 'Specialty Rubber Chemicals';
    $description = "Auropol's specialty rubber chemicals enhance performance and processability in applications such as tires, belts, hoses, footwear, and industrial rubber products. Our portfolio includes bonding agents, peroxide co-agents, flame retardants, antitack agents, tackifiers, and processing aids designed to deliver durability, adhesion, and efficiency.";
}

// Fetch products from DB
$stmt = $pdo->prepare("
    SELECT slug, name, image 
    FROM products 
    WHERE category = :category 
    ORDER BY name ASC
");
$stmt->execute(['category' => $category]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Hero Banner -->
<section class="product-hero">
  <div class="product-hero-overlay"></div>
</section>

<!-- Main Content -->
<section class="product-content-section">
  <div class="product-intro">
    <nav class="breadcrumb">
      <a href="/">Home</a>
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
        <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span>Products</span>
    </nav>

    <h1 class="product-main-title"><?= htmlspecialchars($title) ?></h1>
    <p class="product-intro-text"><?= htmlspecialchars($description) ?></p>
  </div>

  <!-- Product Grid -->
  <div class="product-grid">
    <?php foreach ($products as $product): ?>
      <a href="/product.php?slug=<?= urlencode($product['slug']) ?>" class="product-card-item">
        <div class="product-card-image">
          <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
          <div class="product-card-overlay"></div>
        </div>
        <div class="product-card-text">
          <h3><?= htmlspecialchars($product['name']) ?></h3>
          <button class="product-card-arrow">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path d="M4 10H16M16 10L10 4M16 10L10 16"
                    stroke="white" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
