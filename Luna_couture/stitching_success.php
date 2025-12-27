<?php
session_start();
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Request Submitted | Luna Couture</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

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
  <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
  <li class="nav-item"><a class="nav-link active" href="customstitching.php">Custom Stitching</a></li>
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

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 text-center shadow" style="max-width:450px;">
    
    <i class="bi bi-scissors text-success" style="font-size:70px;"></i>

    <h3 class="mt-3">Request Submitted Successfully!</h3>

    <p class="text-muted mt-2">
      Thank you for choosing Luna Couture.<br>
      We have received your custom stitching request.<br>
      Our team will contact you shortly.
    </p>

    <a href="customstitching.php" class="btn btn-dark mt-3">
      New Stitching Request
    </a>

    <a href="index.php" class="btn btn-outline-dark mt-2">
      Go to Home
    </a>

  </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white py-4 mt-0">
  <div class="container text-center">
    <p class="mb-1">© 2025 Luna Couture</p>
    <p class="mb-0">Fashion | Custom Stitching | Boutique</p>
  </div>
</footer>

</body>
</html>
