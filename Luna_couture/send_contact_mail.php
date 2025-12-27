<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/src/Exception.php';
require __DIR__ . '/src/PHPMailer.php';
require __DIR__ . '/src/SMTP.php';
require __DIR__ . '/db_connect.php';

$name    = $_POST['name'] ?? '';
$email   = $_POST['email'] ?? '';
$phone   = $_POST['phone'] ?? '';
$message = $_POST['message'] ?? '';

if ($name === '' || $email === '' || $message === '') {
  echo "missing";
  exit;
}

/* ---------- INSERT INTO DATABASE ---------- */
$stmt = $conn->prepare(
  "INSERT INTO contact_queries (name, email, phone, message)
   VALUES (?, ?, ?, ?)"
);

$stmt->bind_param("ssss", $name, $email, $phone, $message);
$stmt->execute();
$stmt->close();

/* ---------- SEND MAIL ---------- */
$mail = new PHPMailer(true);

try {
  $mail->isSMTP();
  $mail->Host = 'smtp.gmail.com';
  $mail->SMTPAuth = true;
  $mail->Username = 'jeevikaajay1206@gmail.com';
  $mail->Password = 'rdsrckzigyspofvu';
  $mail->SMTPSecure = 'tls';
  $mail->Port = 587;

  $mail->setFrom('jeevikaajay1206@gmail.com', 'Luna Couture');
  $mail->addAddress('jeevikaajay1206@gmail.com');
  $mail->addReplyTo($email, $name);

  $mail->Subject = 'New Contact Query - Luna Couture';

  $mail->Body = "
Name: $name
Email: $email
Phone: $phone

Message:
$message
";

  $mail->send();

  echo "success";

} catch (Exception $e) {
  echo "mail_error";
}
