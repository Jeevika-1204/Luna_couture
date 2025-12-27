<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Luna Couture | Contact</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Common CSS -->
<link rel="stylesheet" href="style.css">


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
  <li class="nav-item"><a class="nav-link" href="customstitching.php">Custom Stitching</a></li>
  <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
  <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>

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


<div class="bb">

<section class="contact-section">
  <div class="container mt-2 pt-2">
    <div class="row g-4">

      <section class="pb-3 mt-2 text-center">
        <div class="container">
          <h1 class="fw-bold" style="color: black;">Contact Us</h1>
          <p class="lead" style="color: black;" >We would love to hear from you! Send us your queries or feedback.</p>
        </div>
      </section>


      <!-- LEFT SIDE : CONTACT INFO -->
      <div class="col-md-5">
        <div class="glass-box h-100 contact-info">
  <h3 class="mb-4">Get in Touch</h3>

  <p>
    <a href="https://maps.google.com/?q=Madurai, Tamil Nadu" target="_blank" class="contact-link">
      <i class="bi bi-geo-alt-fill"></i> Madurai, Tamil Nadu
    </a>
  </p>

  <p>
    <a href="tel:+919876543210" class="contact-link">
      <i class="bi bi-telephone-fill"></i> +91 98765 43210
    </a>
  </p>

  <p>
    <a href="mailto:jeevikaajay1206@gmail.com" class="contact-link">
      <i class="bi bi-envelope-fill"></i> lunacouture@gmail.com
    </a>
  </p>

  <p class="mt-4">
    <a href="https://www.instagram.com/luna_couture" target="_blank" class="contact-link">
      <i class="bi bi-instagram"></i> @luna_couture
    </a>
  </p>

  <p class="mt-4">
    We’d love to hear from you.  
    Send us your queries, feedback, or collaboration requests.
  </p>
</div>

      </div>

      <!-- RIGHT SIDE : CONTACT FORM -->
      <div class="col-md-7">
        <div class="glass-box">
          <h3 class="mb-4">Send Us a Message</h3>

          <form id="contactForm">

            <div class="mb-3">
              <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="mb-3">
              <input type="email" name="email" class="form-control" placeholder="Your Email" required>
            </div>
            <div class="mb-3">
              <input type="text" name="phone" class="form-control" placeholder="Your Phone Number" required>
            </div>
            <div class="mb-3">
              <textarea name="message" class="form-control" rows="4" placeholder="Your Message" required></textarea>
            </div>

           <button type="submit" class="btn btn-success px-4">
  Submit
</button>

          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- SUCCESS MODAL -->
<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header border-0">
        <button type="button" class="btn-close" id="closeModalBtn" data-bs-dismiss="modal"></button>

      </div>
      <div class="modal-body pb-4">
        <i class="bi bi-check-circle-fill text-success" style="font-size:60px;"></i>
        <h4 class="mt-3">Message Sent!</h4>
        <p>Your query has been submitted successfully.<br>We will contact you soon.</p>
      </div>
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



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

  $("#contactForm").on("submit", function (e) {
    e.preventDefault();
    console.log("Submit clicked");

    $.ajax({
      url: "send_contact_mail.php",
      type: "POST",
      data: $(this).serialize(),
      success: function (response) {
        console.log("Server response:", response);

        if (response.trim() === "success") {
          $("#contactForm")[0].reset();
          const modal = new bootstrap.Modal(
            document.getElementById("successModal")
          );
          modal.show();
        } else {
          alert("Mail failed: " + response);
        }
      },
      error: function (xhr) {
        alert("AJAX error: " + xhr.status);
      }
    });
  });

});
</script>

<script>
document.getElementById("successModal").addEventListener("hidden.bs.modal", function () {
  window.location.href = "contact.php";
});
</script>



<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
