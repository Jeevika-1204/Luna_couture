<?php
use PHPMailer\PHPMailer\PHPMailer;
require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';

$conn = new mysqli("localhost","root","","luna_couture");

$name=$_POST['name'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$address=$_POST['address'];
$items=$_POST['items'];
$total=$_POST['total'];

$conn->query("INSERT INTO orders (name,phone,email,address,items,total)
VALUES ('$name','$phone','$email','$address','$items','$total')");

$mail = new PHPMailer();
$mail->isSMTP();
$mail->Host='smtp.gmail.com';
$mail->SMTPAuth=true;
$mail->Username='jeevikaajay1206@gmail.com';
$mail->Password='rdsrckzigyspofvu';
$mail->SMTPSecure='tls';
$mail->Port=587;

$mail->setFrom('jeevikaajay1206@gmail.com','Luna Couture');
$mail->addAddress('jeevikaajay1206@gmail.com');
$mail->Subject='New Shop Order';
$mail->Body="Name:$name\nPhone:$phone\nEmail:$email\nAddress:$address\nItems:$items\nTotal:$total";
$mail->send();

echo "<script>
localStorage.removeItem('cart');
window.location.href = 'order_success.php';
</script>";

