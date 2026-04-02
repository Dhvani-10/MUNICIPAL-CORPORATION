<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/PHPMailer/src/PHPMailer.php';
require 'vendor/PHPMailer/src/SMTP.php';
require 'vendor/PHPMailer/src/Exception.php';

$email = $_GET['email'];

$mail = new PHPMailer(true);

try{
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'bodaliyadhvani@gmail.com';
    $mail->Password = 'hpvy thoh rgyg ppre';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('bodaliyadhvani@gmail.com','NMC');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Password Changed Successfully';

    $mail->Body = "
        <h2 style='color:#28a745;'>Password Changed Successfully ✅</h2>
        <p>Your password has been updated successfully.</p>
        <p>If this was not you, contact support immediately.</p>
        <br>
        <b>NMC Team</b>
    ";

    $mail->send();

} catch(Exception $e){
    echo $mail->ErrorInfo;
}

// ✅ Finally redirect to login
header("Location: login.php");
exit;
?>