<?php
session_start();
?>


<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost","root","","luna_couture");
if ($conn->connect_error) {
  die("DB Error: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM products");
$products = [];

while ($row = $result->fetch_assoc()) {
  $products[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Luna Couture | Shop</title>
<link rel="stylesheet" href="style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

<div class="main-content"><!-- ✅ START -->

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

<!-- SHOP SECTION -->
<div class="container py-4 shop-section">
  <h2 class="text-center mb-3">Shop</h2>

  <div class="text-center mb-3">
    <button class="btn btn-outline-dark filter-btn" data-category="all">All</button>
    <button class="btn btn-outline-dark filter-btn" data-category="Blouse">Blouse</button>
    <button class="btn btn-outline-dark filter-btn" data-category="Chudi">Chudi</button>
    <button class="btn btn-outline-dark filter-btn" data-category="Frock">Frock</button>
    <button class="btn btn-outline-dark filter-btn" data-category="Maxi">Maxi</button>
  </div>

  <div class="row" id="productList"></div>
</div>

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

</div><!-- ✅ END main-content -->

<!-- FOOTER -->
<footer class="bg-dark text-white py-4">
  <div class="container text-center">
    <p class="mb-1">© 2025 Luna Couture</p>
    <p class="mb-0">Fashion | Custom Stitching | Boutique</p>
  </div>
</footer>

<script>
window.products = <?php echo json_encode($products); ?>;
</script>
<script src="js/shop.js"></script>

</body>
</html>
