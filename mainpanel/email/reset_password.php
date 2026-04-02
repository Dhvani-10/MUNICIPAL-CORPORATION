<?php
$conn = mysqli_connect("localhost","root","","nmc");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/PHPMailer/src/PHPMailer.php';
require 'vendor/PHPMailer/src/SMTP.php';
require 'vendor/PHPMailer/src/Exception.php';

$email = $_GET['email'];

$success = false;
$error = "";

if(isset($_POST['submit'])){

    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if($new_password == $confirm_password){

        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = "UPDATE register SET password='$hashed_password' WHERE email='$email'";
        mysqli_query($conn,$update);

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
            ";

            $mail->send();

            $success = true; // ✅ flag set

        } catch(Exception $e){
            $error = "Email Failed!";
        }

    } else {
        $error = "Passwords do not match";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{
    margin:0;
    padding:0;
    font-family: 'Segoe UI', sans-serif;
    background:#f4f6f9;
}

.container{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    background:#fff;
    padding:30px;
    width:360px;
    border-radius:8px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    text-align:center;
    border-top:4px solid #ffc107;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:10px;
    background:#0d6efd;
    color:#fff;
    border:none;
    border-radius:5px;
}
</style>

</head>
<body>

<div class="container">
    <div class="card">

        <h2>Reset Password</h2>

        <form method="post">
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" name="submit">Update Password</button>
        </form>

    </div>
</div>

<?php if($success){ ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: 'Password changed & Email sent successfully',
    confirmButtonColor: '#0d6efd'
}).then(() => {
    window.location='../login.php';
});
</script>
<?php } ?>

<?php if($error!=""){ ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error!',
    text: '<?php echo $error; ?>'
});
</script>
<?php } ?>

</body>
</html>