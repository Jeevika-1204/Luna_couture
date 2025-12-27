<?php
require 'db_connect.php';

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
  die("All fields are required");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
  "INSERT INTO customers (name, email, phone, password)
   VALUES (?, ?, ?, ?)"
);

$stmt->bind_param("ssss", $name, $email, $phone, $hashedPassword);

if ($stmt->execute()) {
  header("Location: login.html");
  exit;
} else {
  echo "
    <script>
      alert('This email is already registered. Please login.');
      window.location.href = 'login.html';
    </script>
  ";
}

$stmt->close();
$conn->close();
