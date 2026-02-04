<?php
// TEMP: static arrays (later we’ll replace with MySQL)
$rubberProducts = [
    ['name' => 'Product 1', 'slug' => 'product-1'],
    ['name' => 'Product 2', 'slug' => 'product-2'],
];

$plasticProducts = [
    ['name' => 'Product A', 'slug' => 'product-a'],
    ['name' => 'Product B', 'slug' => 'product-b'],
];
?>

<header class="header">
  <div class="header-container">

    <!-- Logo -->
    <a href="/" class="logo-container">
      <img
        src="https://res.cloudinary.com/dgif730br/image/upload/v1763207487/image_304_dt87n0.svg"
        alt="Auropol Group"
        class="header-logo-img"
      />
    </a>

    <!-- Desktop Navigation -->
    <nav class="nav-menu">
      <a href="/" class="nav-link">Home</a>
      <a href="/about.php" class="nav-link">About Us</a>

      <!-- Products Dropdown -->
      <div class="nav-item nav-dropdown">
        <button class="nav-link nav-dropdown-toggle" type="button">
          Products
          <svg width="10" height="6" viewBox="0 0 10 6">
            <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" />
          </svg>
        </button>

        <div class="dropdown-menu dropdown-mega">

          <div class="dropdown-mega-categories">
            <a href="/products.php?category=rubber"
               class="dropdown-mega-category"
               data-category="rubber">
              Specialty Rubber Chemicals
            </a>

            <a href="/products.php?category=plastic"
               class="dropdown-mega-category"
               data-category="plastic">
              Plastic Additives
            </a>
          </div>

          <div class="dropdown-mega-products">
            <div class="dropdown-column-header">
              <span id="products-title"></span>
            </div>

            <div class="dropdown-list" id="products-list"></div>
          </div>

        </div>
      </div>

      <a href="/rd-technology.php" class="nav-link">R &amp; D Technology</a>
      <a href="/careers.php" class="nav-link">Careers</a>
      <a href="/contact.php" class="nav-link">Contact Us</a>
    </nav>

    <!-- Enquire -->
    <div class="header-right">
      <a href="/enquiry.php" class="enquire-btn">
        Enquire Now →
      </a>

      <button class="hamburger-menu" id="hamburger">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<script>
const rubberProducts = <?php echo json_encode($rubberProducts); ?>;
const plasticProducts = <?php echo json_encode($plasticProducts); ?>;

const productsList = document.getElementById('products-list');
const productsTitle = document.getElementById('products-title');

document.querySelectorAll('.dropdown-mega-category').forEach(item => {
  item.addEventListener('mouseenter', () => {
    const category = item.dataset.category;
    const products = category === 'rubber' ? rubberProducts : plasticProducts;

    productsTitle.textContent =
      category === 'rubber'
        ? 'Specialty Rubber Chemicals'
        : 'Plastic Additives';

    productsList.innerHTML = products.map(p =>
      `<a href="/product.php?slug=${p.slug}" class="dropdown-link">${p.name}</a>`
    ).join('');
  });
});

// Mobile menu
document.getElementById('hamburger').addEventListener('click', () => {
  document.body.classList.toggle('menu-open');
});
</script>
