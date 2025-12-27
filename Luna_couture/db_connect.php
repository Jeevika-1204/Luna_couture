<?php
$conn = new mysqli("localhost", "root", "", "luna_couture");

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>


