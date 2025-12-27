<?php
session_start();
require 'db_connect.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
  die("All fields are required");
}

/* FETCH USER */
$stmt = $conn->prepare(
  "SELECT id, name, password FROM customers WHERE email = ?"
);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
  $user = $result->fetch_assoc();

  /* VERIFY PASSWORD */
  if (password_verify($password, $user['password'])) {

    $_SESSION['customer_id'] = $user['id'];
    $_SESSION['customer_name'] = $user['name'];

    header("Location: index.php");
    exit;

  } else {
    echo "<script>alert('Invalid password'); window.history.back();</script>";
  }
} else {
  echo "<script>alert('Email not registered'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
