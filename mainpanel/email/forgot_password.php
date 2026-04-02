<?php
$conn = mysqli_connect("localhost","root","","nmc");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/PHPMailer/src/PHPMailer.php';
require 'vendor/PHPMailer/src/SMTP.php';
require 'vendor/PHPMailer/src/Exception.php';

$error = "";
$success = "";

if(isset($_POST['submit'])){

    $email = $_POST['email'];

    $query = "SELECT * FROM register WHERE email='$email'";
    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) > 0){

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
            $mail->Subject = 'Password Reset Request';

            $mail->Body = "
                <h3>Password Reset Request</h3>
                <p>Your request has been received.</p>
                <p>Please proceed to reset your password.</p>
                <br>
                <b>NMC Team</b>
            ";

            $mail->send();

            echo "<script>
                alert('Email sent successfully!');
                window.location='reset_password.php?email=$email';
            </script>";

        }
        catch(Exception $e){
            $error = "Email could not be sent!";
        }
    }
    else{
        $error = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>

<style>
body{
    margin:0;
    padding:0;
    font-family: 'Segoe UI', sans-serif;
    background: #eef2f7;
}

.container{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    background:#ffffff;
    padding:35px 30px;
    width:360px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    text-align:center;
}

.card h2{
    margin-bottom:20px;
    color:#333;
}

input{
    width:100%;
    padding:12px;
    margin:12px 0;
    border-radius:6px;
    border:1px solid #dcdcdc;
    font-size:14px;
    transition:0.3s;
}

input:focus{
    border-color:#0d6efd;
    outline:none;
    box-shadow:0 0 5px rgba(13,110,253,0.2);
}

button{
    width:100%;
    padding:12px;
    background:#0d6efd;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:15px;
    transition:0.3s;
}

button:hover{
    background:#0b5ed7;
}

.msg{
    margin-top:15px;
    font-weight:500;
    font-size:14px;
}

.success{
    color:#28a745;
}

.error{
    color:#dc3545;
}
</style>

</head>
<body>

<div class="container">
    <div class="card">

        <h2>Forgot Password</h2>

        <form method="post">
            <input type="email" name="email" placeholder="Enter Email" required>
            <button type="submit" name="submit">Submit</button>
        </form>

        <?php if($error!=""){ ?>
            <p class="msg error"><?php echo $error; ?></p>
        <?php } ?>

    </div>
</div>

</body>
</html>