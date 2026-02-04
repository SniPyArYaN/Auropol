<?php
include 'data/products.php';
include 'includes/header.php';

$slug = $_GET['slug'] ?? '';
$product = $productsData[$slug] ?? null;

if (!$product) {
  echo "<h2 style='padding:40px'>Product not found</h2>";
  include 'includes/footer.php';
  exit;
}

$categoryTitle = $product['category'] === 'plastic'
  ? 'Plastic Additives'
  : 'Specialty Rubber Chemicals';
?>

<div class="product-detail-page">

  <!-- Hero Section -->
  <section class="product-detail-hero">
    <div class="product-detail-hero-overlay"></div>

    <div class="product-detail-breadcrumb">
      <a href="/">Home</a> →
      <a href="/products.php?category=<?= $product['category'] ?>">Products</a> →
      <span><?= htmlspecialchars($product['title']) ?></span>
    </div>

    <h1 class="product-detail-hero-title">
      <?= htmlspecialchars($product['title']) ?>
    </h1>
  </section>

  <!-- Content -->
  <section class="product-detail-content">
    <div class="product-detail-layout">

      <!-- LEFT -->
      <div class="product-detail-left">

        <div class="product-detail-image-container">
          <img src="<?= $product['image'] ?>"
               alt="<?= htmlspecialchars($product['title']) ?>">
        </div>

        <?php if (!empty($product['description'])): ?>
          <div class="product-detail-description">
            <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
          </div>
        <?php endif; ?>

        <?php if (!empty($product['advantages'])): ?>
          <div class="product-detail-section">
            <h2 class="product-section-heading">Advantages</h2>
            <ul class="product-list-arrows">
              <?php foreach ($product['advantages'] as $adv): ?>
                <li><?= htmlspecialchars($adv) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

      </div>

      <!-- RIGHT SIDEBAR -->
      <div class="product-detail-right">
        <div class="product-list-sidebar">
          <h2 class="product-list-title">Product List</h2>
          <ul class="product-list-items">
            <?php foreach ($productsData as $key => $item): ?>
              <?php if ($item['category'] === $product['category']): ?>
                <li class="<?= $key === $slug ? 'active' : '' ?>">
                  <a href="/product.php?slug=<?= $key ?>">
                    <?= htmlspecialchars($item['title']) ?>
                  </a>
                </li>
              <?php endif; ?>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

    </div>
  </section>
</div>

<?php include 'includes/footer.php'; ?>
