<?php
// Database Connection
$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

// PHPMailer Include
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'email/vendor/PHPMailer/src/PHPMailer.php';
require 'email/vendor/PHPMailer/src/SMTP.php';
require 'email/vendor/PHPMailer/src/Exception.php';

$msg = ""; // Message to show success/error

if(isset($_POST['submit'])){
    // Input Data
    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $dob = $_POST['dob'];
    $pob = mysqli_real_escape_string($conn,$_POST['pob']);
    $father = mysqli_real_escape_string($conn,$_POST['father']);
    $mother = mysqli_real_escape_string($conn,$_POST['mother']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);

    // Generate Application ID
    $appid = "BC".rand(1000,9999);

    // Insert into Database
    $sql = "INSERT INTO birth_applications(application_id, fullname, dob, pob, father, mother, email, mobile, status) 
            VALUES('$appid','$fullname','$dob','$pob','$father','$mother','$email','$mobile','Pending')";
    
    if(mysqli_query($conn,$sql)){
        // Send Confirmation Email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'bodaliyadhvani@gmail.com'; // <-- Replace with your Gmail
            $mail->Password = 'hpvy thoh rgyg ppre';   // <-- Replace with App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('bodaliyadhvani@gmail.com','Navsari Municipal Corporation');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = "Birth Certificate Application Received";
            $mail->Body = "
                <h3>Birth Application Submitted Successfully</h3>
                <p>Dear $fullname,</p>
                <p>Your application for Birth Certificate has been successfully submitted.</p>
                <p><b>Application ID:</b> $appid</p>
                <p>You will receive your certificate within 3-5 working days.</p>
                <br>
                <p>Thank You,<br>Navsari Municipal Corporation</p>
            ";

            $mail->send();
            $msg = "Application Submitted Successfully. Confirmation Email sent!";
        } catch (Exception $e) {
            $msg = "Application Submitted, but Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        $msg = "Database Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Birth Certificate Application</title>

  <?php include("csslink.php"); ?>
   
  <style>
    body {
      background: #f4f7f6; /* template light grey */
    }

    .form-container {
      max-width: 900px;
      margin: 50px auto;
      padding: 30px;
      background: #ffffff;
      border-radius: 10px;
      box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
    }

    .form-title {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 700;
      color: #364d59;
      position: relative;
    }

    .form-title::after {
      content: "";
      width: 60px;
      height: 3px;
      background: #feb900; /* yellow accent */
      display: block;
      margin: 10px auto 0;
    }

    .form-label {
      font-weight: 600;
      color: #364d59;
    }

    .form-control {
      border-radius: 6px;
      padding: 10px;
      border: 1px solid #ccc;
    }

    .form-control:focus {
      border-color: #feb900;
      box-shadow: none;
    }

    .btn-custom {
      background: #feb900;
      color: #fff;
      padding: 12px;
      border-radius: 8px;
      font-weight: 600;
      border: none;
      transition: 0.3s;
    }

    .btn-custom:hover {
      background: #e0a800;
    }

    .msg {
      text-align: center;
      font-weight: 600;
      padding: 10px;
      color: green;
      margin-bottom: 15px;
    }
  </style>
</head>

<body>

<?php include("header.php"); ?> 
<main class="main">

  <!-- Page Title -->
    <div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
      <div class="container position-relative">
        <h1>Birth Certificate</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="services.php">Services</a></li>
            <li class="current">Birth Certificate</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

<div class="container">
  <div class="form-container">

    <h2 class="form-title">Birth Certificate Application</h2>

    <?php if($msg != "") { echo '<div class="msg">'.$msg.'</div>'; } ?>

    <form action="" method="POST">

      <div class="row">

        <!-- Full Name -->
<div class="col-md-6 mb-3">
  <label class="form-label">Full Name</label>
  <input type="text" name="fullname" class="form-control" 
         placeholder="Enter Full Name"
         pattern="[A-Za-z ]{3,50}" 
         title="Only letters allowed (3-50 characters)"
         required>
</div>

<!-- DOB -->
<div class="col-md-6 mb-3">
  <label class="form-label">Date of Birth</label>
  <input type="date" name="dob" class="form-control" 
         max="<?php echo date('Y-m-d'); ?>" 
         required>
</div>

<!-- Place of Birth -->
<div class="col-md-6 mb-3">
  <label class="form-label">Place of Birth</label>
  <input type="text" name="pob" class="form-control" 
         placeholder="City / Town / Village"
         pattern="[A-Za-z ]{3,50}" 
         title="Only letters allowed"
         required>
</div>

<!-- Father's Name -->
<div class="col-md-6 mb-3">
  <label class="form-label">Father's Name</label>
  <input type="text" name="father" class="form-control" 
         placeholder="Father Name"
         pattern="[A-Za-z ]{3,50}" 
         title="Only letters allowed"
         required>
</div>

<!-- Mother's Name -->
<div class="col-md-6 mb-3">
  <label class="form-label">Mother's Name</label>
  <input type="text" name="mother" class="form-control" 
         placeholder="Mother Name"
         pattern="[A-Za-z ]{3,50}" 
         title="Only letters allowed"
         required>
</div>

<!-- Email -->
<div class="col-md-6 mb-3">
  <label class="form-label">Email</label>
  <input type="email" name="email" class="form-control" 
         placeholder="Enter Email"
         required>
</div>

<!-- Mobile -->
<div class="col-md-6 mb-3">
  <label class="form-label">Mobile Number</label>
  <input type="tel" name="mobile" class="form-control" 
         pattern="[0-9]{10}" 
         maxlength="10"
         title="Enter exactly 10 digits"
         placeholder="Enter Mobile Number"
         required>
</div>
      </div>

      <div class="text-center mt-3">
        <button type="submit" name="submit" class="btn btn-custom w-50">
          Submit Application
        </button>
      </div>

    </form>

  </div>
</div>

</main>
<?php include("footer.php"); ?> 
<?php include("jslink.php"); ?> 
</body>
</html>