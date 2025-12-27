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
  
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <div class="card order-card p-4">
        <h3 class="mb-4 text-center">Checkout</h3>

        <form action="send_order.php" method="POST">
          <input type="hidden" name="items" id="items">
          <input type="hidden" name="total" id="total">

          <div class="row mb-3">
            <div class="col-md-6">
              <input class="form-control" name="name" placeholder="Name" required>
            </div>
            <div class="col-md-6">
              <input class="form-control" name="phone" placeholder="Phone" required>
            </div>
          </div>

          <div class="mb-3">
            <input class="form-control" name="email" placeholder="Email" required>
          </div>

          <div class="mb-3">
            <textarea class="form-control" name="address" placeholder="Address" rows="3" required></textarea>
          </div>

          <div class="order-summary mb-3" id="summary"></div>

          <div class="text-end">
            <button class="btn btn-success px-4">
              Place Order
            </button>
          </div>
        </form>

      </div>

    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white py-4">
  <div class="container text-center">
    <p class="mb-1">© 2025 Luna Couture</p>
    <p class="mb-0">Fashion | Custom Stitching | Boutique</p>
  </div>
</footer>

<script src="js/order.js"></script>

</body>
</html>