<?php
session_start();
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <title>Document</title>

<link rel="stylesheet" href="style.css">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

  <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <img  src="image/luna.png">
    <a class="navbar-brand" href="#">Luna Couture</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav" >
      <ul class="navbar-nav ms-auto">
  <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
  <li class="nav-item"><a class="nav-link active" href="shop.php">Shop</a></li>
  <li class="nav-item"><a class="nav-link" href="customstitching.php">Custom Stitching</a></li>
  <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
  <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>

  <?php if (isset($_SESSION['customer_id'])): ?>
    <li class="nav-item">
      <span class="nav-link text-warning">
        Hi, <?php echo htmlspecialchars($_SESSION['customer_name']); ?>
      </span>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="logout.php">Logout</a>
    </li>
  <?php else: ?>
    <li class="nav-item">
      <a class="nav-link" href="login.html">Login</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="register.html">Register</a>
    </li>
  <?php endif; ?>
</ul>
    </div>
  </div>
</nav>
 

<!-- CART ICON -->
<div style="position:fixed; top:100px; right:20px; z-index:1000;">
  <a href="cart.php" class="btn btn-dark position-relative">
    <i class="bi bi-cart"></i>
    <span id="cartCount"
      class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
      0
    </span>
  </a>
</div>
<section class="product-page-section">
  <div class="container h-100">

    <!-- BACK TO SHOP -->
    <a href="shop.php" class="back-to-shop">
      <i class="bi bi-arrow-left"></i> Back to Shop
    </a>

    <div id="productDetails" class="h-100"></div>
  </div>
</section>



<!-- FOOTER -->
<footer class="bg-dark text-white py-4">
  <div class="container text-center">
    <p class="mb-1">© 2025 Luna Couture</p>
    <p class="mb-0">Fashion | Custom Stitching | Boutique</p>
  </div>
</footer>

<script src="js/product.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 
</body>
</html>