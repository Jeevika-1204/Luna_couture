<?php
session_start();
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Luna Couture - Custom Stitching</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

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
  <li class="nav-item"><a class="nav-link " href="index.php">Home</a></li>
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
<div class="hoo">
<section class="py-5   text-center">
  <div class="container">
    <h1 class="fw-bold">Custom Stitching Order</h1>
    <p class="lead">Design your perfect outfit with Luna Couture</p>
  </div>
</section>

<section class="py-5">
  <div class="container">

    <form action="send_stitching_mail.php" method="POST">

      <!-- CUSTOMER DETAILS -->
      <h4>Customer Details</h4>
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="col-md-4">
          <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="col-md-4">
          <input type="text" name="phone" class="form-control" placeholder="Mobile Number" required>
        </div>
      </div>

      <!-- STITCHING OPTION -->
      <h4>Choose Stitching Option</h4>
      <select class="form-select mb-4" id="caseSelect" name="case" required>
        <option value="">-- Select Option --</option>
        <option value="Fabric & Measurement via Courier">Fabric & Measurement via Courier</option>
        <option value="Measurement via Courier, Fabric from Website">Measurement via Courier, Fabric from Website</option>
        <option value="Fabric & Measurement Entered Online">Fabric & Measurement Entered Online</option>
        <option value="Fabric via Courier, Measurement Entered Online">Fabric via Courier, Measurement Entered Online</option>
      </select>

      <!-- COURIER ADDRESS -->
      <div id="courierAddress" class="alert alert-info d-none">
        <strong>Courier Address:</strong><br>
        Luna Couture,<br>
        25, Fashion Street,<br>
        Chennai – 600001
      </div>

      <!-- FABRIC -->
      <div id="fabricList" class="mb-4 d-none">
        <label class="form-label">Select Fabric</label>
        <select class="form-select" name="fabric">
          <option>Soft Silk</option>
          <option>Cotton</option>
          <option>Georgette</option>
          <option>Rayon</option>
        </select>
      </div>

      <!-- MEASUREMENTS -->
      <div id="measurementForm" class="mb-4 d-none">
        <h5>Enter Measurements</h5>
        <div class="row g-3">
          <div class="col-md-4">
            <input type="text" name="bust" class="form-control" placeholder="Bust">
          </div>
          <div class="col-md-4">
            <input type="text" name="waist" class="form-control" placeholder="Waist">
          </div>
          <div class="col-md-4">
            <input type="text" name="hip" class="form-control" placeholder="Hip">
          </div>
        </div>
      </div>

      <!-- DELIVERY -->
      <h4>Delivery Method</h4>
      <div class="mb-3">
        <label><input type="radio" name="delivery" value="Home Delivery" required> Home Delivery</label>
        <label class="ms-3"><input type="radio" name="delivery" value="Store Pickup"> Store Pickup</label>
      </div>

      <!-- ADDRESS -->
      <h4>Address Details</h4>
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <input type="text" name="address" class="form-control" placeholder="House / Street" required>
        </div>
        <div class="col-md-3">
          <input type="text" name="city" class="form-control" placeholder="City" required>
        </div>
        <div class="col-md-3">
          <input type="text" name="pincode" class="form-control" placeholder="Pincode" required>
        </div>
      </div>

      <!-- NOTES -->
      <div class="mb-4">
        <label class="form-label">Additional Instructions</label>
        <textarea name="notes" class="form-control" rows="4"></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Submit Stitching Order</button>
    </form>

  </div>
</section>



<script>
  $('#caseSelect').change(function () {
    let val = $(this).val();
    $('#courierAddress, #fabricList, #measurementForm').addClass('d-none');

    if (val.includes('Courier')) $('#courierAddress').removeClass('d-none');
    if (val.includes('Fabric from Website') || val.includes('Entered Online')) $('#fabricList').removeClass('d-none');
    if (val.includes('Entered Online')) $('#measurementForm').removeClass('d-none');
  });
</script>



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
