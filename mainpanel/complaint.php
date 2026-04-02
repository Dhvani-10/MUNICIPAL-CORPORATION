<?php
// PHPMailer include
require 'email/vendor/PHPMailer/src/PHPMailer.php';
require 'email/vendor/PHPMailer/src/SMTP.php';
require 'email/vendor/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// FPDF include
require 'fpdf/fpdf.php';

$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){ die("Connection Failed"); }

if(isset($_POST['submit'])){

    $name = mysqli_real_escape_string($conn,$_POST['full_name']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $department_id = mysqli_real_escape_string($conn,$_POST['department_id']);
    $location = mysqli_real_escape_string($conn,$_POST['location']);
    $subject = mysqli_real_escape_string($conn,$_POST['subject']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);

    // ✅ Correct folder path
    $upload_folder = "../adminpanel/uploads/";

    // ✅ Folder auto create
    if(!file_exists($upload_folder)){
        mkdir($upload_folder,0777,true);
    }

    // Image upload
    $image = $_FILES['complaint_image']['name'];
    $temp = $_FILES['complaint_image']['tmp_name'];

    if($image != ""){
        move_uploaded_file($temp, $upload_folder.$image);
    }

    // Insert complaint
    $query = "INSERT INTO complaints 
    (full_name,mobile,email,department_id,location,subject,description,complaint_image) 
    VALUES 
    ('$name','$mobile','$email','$department_id','$location','$subject','$description','$image')";

    if(mysqli_query($conn,$query)){

        // Generate PDF
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0,10,'Complaint Registration',0,1,'C');
        $pdf->Ln(5);

        $pdf->SetFont('Arial','',12);
        $pdf->Cell(50,10,'Full Name:',0,0); $pdf->Cell(0,10,$name,0,1);
        $pdf->Cell(50,10,'Mobile:',0,0); $pdf->Cell(0,10,$mobile,0,1);
        $pdf->Cell(50,10,'Email:',0,0); $pdf->Cell(0,10,$email,0,1);
        $pdf->Cell(50,10,'Department:',0,0); $pdf->Cell(0,10,$department_id,0,1);
        $pdf->Cell(50,10,'Location:',0,0); $pdf->Cell(0,10,$location,0,1);
        $pdf->Cell(50,10,'Subject:',0,0); $pdf->Cell(0,10,$subject,0,1);
        $pdf->MultiCell(0,10,'Description: '.$description,0,1);

        if($image != ""){
            $pdf->Ln(5);
            $pdf->Cell(0,10,'Attached Image:',0,1);
            $pdf->Image($upload_folder.$image,null,null,100);
        }

        $pdf_file = $upload_folder."Complaint_".time().".pdf";
        $pdf->Output('F',$pdf_file);

        // Send Email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'bodaliyadhvani@gmail.com';
            $mail->Password = 'hpvy thoh rgyg ppre';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('bodaliyadhvani@gmail.com', 'NMC Complaint System');
            $mail->addAddress($email, $name);

            $mail->Subject = 'Complaint Registered Successfully';
            $mail->Body = "Dear $name,\n\nYour complaint has been registered successfully.\nPlease find attached PDF.\n\nThank you,\nNMC Team";

            $mail->addAttachment($pdf_file);
            $mail->send();

            echo "<script>alert('Complaint Submitted Successfully & Email Sent');</script>";

        } catch (Exception $e) {
            echo "<script>alert('Complaint Submitted but Email Error: {$mail->ErrorInfo}');</script>";
        }

    } else {
        echo "<script>alert('Error submitting complaint.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Submit Complaint</title>
<?php include("csslink.php"); ?>
</head>
<body>

<?php include("header.php"); ?>

<main class="main">

<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
  <div class="container position-relative">
    <h1>Complaint</h1>
  </div>
</div>

<section class="section py-5">
<div class="container">
<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow border-0 p-5">

<div class="text-center mb-4">
    <h2 class="fw-bold">Register Your Complaint</h2>
</div>

<form method="POST" enctype="multipart/form-data">

<div class="row gy-3">

<!-- FULL NAME -->
<div class="col-md-12">
<label class="form-label fw-semibold">Full Name</label>
<input type="text" name="full_name" class="form-control" required
pattern="[A-Za-z\s]+"
title="Only letters allowed">
</div>

<!-- MOBILE -->
<div class="col-md-6">
<label class="form-label fw-semibold">Mobile Number</label>
<input type="text" name="mobile" class="form-control" required
pattern="[0-9]{10}"
maxlength="10"
title="Enter exactly 10 digits">
</div>

<!-- EMAIL -->
<div class="col-md-6">
<label class="form-label fw-semibold">Email Address</label>
<input type="email" name="email" class="form-control" required>
</div>

<!-- DEPARTMENT -->
<div class="col-md-12">
<label class="form-label fw-semibold">Select Department</label>
<select name="department_id" class="form-control" required>
<option value="">-- Choose Department --</option>
<?php
$dept = mysqli_query($conn,"SELECT id,dept_name FROM departments WHERE status='Active'");
while($d = mysqli_fetch_assoc($dept)){
?>
<option value="<?php echo $d['id']; ?>">
<?php echo $d['dept_name']; ?>
</option>
<?php } ?>
</select>
</div>

<!-- LOCATION -->
<div class="col-md-12">
<label class="form-label fw-semibold">Location of Issue</label>
<input type="text" name="location" class="form-control" required
pattern="[A-Za-z0-9\s,./-]+"
title="Enter full address (House No, Area, City)">
</div>

<!-- SUBJECT -->
<div class="col-md-12">
<label class="form-label fw-semibold">Complaint Subject</label>
<input type="text" name="subject" class="form-control" required
pattern="[A-Za-z\s]+"
title="Only letters allowed">
</div>

<!-- DESCRIPTION -->
<div class="col-md-12">
<label class="form-label fw-semibold">Complaint Description</label>
<textarea name="description" class="form-control" rows="5" required></textarea>
</div>

<!-- IMAGE -->
<div class="col-md-12">
<label class="form-label fw-semibold">Upload Image (Optional)</label>
<input type="file" name="complaint_image" class="form-control"
accept="image/*">
</div>

<!-- SUBMIT -->
<div class="col-md-12 text-center mt-4">
<button type="submit" name="submit" class="btn btn-primary px-5 py-2">
Submit Complaint
</button>
</div>

</div>
</form>
</div>

</div>

</div>
</div>
</section>

</main>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>

</body>
</html>