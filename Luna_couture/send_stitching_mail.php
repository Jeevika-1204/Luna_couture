<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/src/Exception.php';
require __DIR__ . '/src/PHPMailer.php';
require __DIR__ . '/src/SMTP.php';
require __DIR__ . '/db_connect.php';

// FORM DATA
$name     = $_POST['name'];
$email    = $_POST['email'];
$phone    = $_POST['phone'];
$case     = $_POST['case'];
$fabric   = $_POST['fabric'] ?? 'Not Selected';
$delivery = $_POST['delivery'];
$address  = $_POST['address'];
$city     = $_POST['city'];
$pincode  = $_POST['pincode'];
$notes    = $_POST['notes'] ?? 'None';

$bust  = $_POST['bust'] ?? 'N/A';
$waist = $_POST['waist'] ?? 'N/A';
$hip   = $_POST['hip'] ?? 'N/A';

/* ------------------ INSERT INTO DATABASE ------------------ */

$stmt = $conn->prepare("
INSERT INTO custom_stitching_orders
(name, email, phone, stitching_case, fabric, bust, waist, hip, delivery_method, address, city, pincode, notes)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "sssssssssssss",
    $name, $email, $phone, $case, $fabric,
    $bust, $waist, $hip,
    $delivery, $address, $city, $pincode, $notes
);

$stmt->execute();
$stmt->close();

/* ------------------ SEND EMAIL ------------------ */

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'jeevikaajay1206@gmail.com';
    $mail->Password   = 'rdsrckzigyspofvu';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('jeevikaajay1206@gmail.com', 'Luna Couture');
    $mail->addAddress('jeevikaajay1206@gmail.com');
    $mail->addReplyTo($email, $name);

    $mail->Subject = 'New Custom Stitching Order - Luna Couture';

    $mail->Body = "
New Custom Stitching Order

Name: $name
Phone: $phone
Email: $email

Option: $case
Fabric: $fabric

Measurements:
Bust: $bust
Waist: $waist
Hip: $hip

Delivery: $delivery

Address:
$address
$city - $pincode

Notes:
$notes
";

    $mail->send();

   echo "<script>
window.location.href = 'stitching_success.php';
</script>";

} catch (Exception $e) {
    echo "Mail Error: " . $mail->ErrorInfo;
}
?>
