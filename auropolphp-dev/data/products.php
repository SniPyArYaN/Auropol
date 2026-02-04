<?php
// products.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Global CSS -->
  <link rel="stylesheet" href="/assets/css/globals.css">
</head>
<body class="products-page">

  <?php include __DIR__ . '/includes/header.php'; ?>

  <main style="min-height:60vh;">
    <?php
      // This replaces <ProductsContent />
      include __DIR__ . '/includes/products-content.php';
    ?>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
