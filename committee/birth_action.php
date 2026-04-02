<?php
$conn = mysqli_connect("localhost","root","","nmc");

// PHPMailer
require '../mainpanel/email/vendor/PHPMailer/src/PHPMailer.php';
require '../mainpanel/email/vendor/PHPMailer/src/SMTP.php';
require '../mainpanel/email/vendor/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// FPDF
require '../mainpanel/fpdf/fpdf.php';

if(isset($_GET['action']) && isset($_GET['id'])){

    $id = $_GET['id'];
    $action = $_GET['action'];

    // Get Data
    $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM birth_applications WHERE id='$id'"));

    $fullname = $data['fullname'];
    $dob = $data['dob'];
    $pob = $data['pob'];
    $father = $data['father'];
    $mother = $data['mother'];
    $email = $data['email'];
    $appid = $data['application_id'];

    // STATUS
    if($action == "approve"){
        $status = "Approved";
    } else {
        $status = "Rejected";
    }

    mysqli_query($conn,"UPDATE birth_applications SET status='$status' WHERE id='$id'");

    // =========================
    // ✅ APPROVE CASE
    // =========================
    if($status == "Approved"){

        // ===== PDF DESIGN =====
        $pdf = new FPDF();
        $pdf->AddPage();

        // Border
        $pdf->Rect(5,5,200,287);

        // LOGO (optional - agar file hai to)
        // $pdf->Image('../mainpanel/assets/img/logo.png',10,10,30);

        // HEADER
        $pdf->SetFont('Arial','B',18);
        $pdf->Cell(0,10,'Navsari Municipal Corporation',0,1,'C');

        $pdf->SetFont('Arial','',12);
        $pdf->Cell(0,8,'Government of Gujarat',0,1,'C');

        $pdf->Ln(5);

        // TITLE
        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0,10,'BIRTH CERTIFICATE',0,1,'C');

        $pdf->Ln(10);

        // DATA
        $pdf->SetFont('Arial','',12);

        $pdf->Cell(60,10,'Full Name:',0,0);
        $pdf->Cell(0,10,$fullname,0,1);

        $pdf->Cell(60,10,'Date of Birth:',0,0);
        $pdf->Cell(0,10,$dob,0,1);

        $pdf->Cell(60,10,'Place of Birth:',0,0);
        $pdf->Cell(0,10,$pob,0,1);

        $pdf->Cell(60,10,'Father Name:',0,0);
        $pdf->Cell(0,10,$father,0,1);

        $pdf->Cell(60,10,'Mother Name:',0,0);
        $pdf->Cell(0,10,$mother,0,1);

        $pdf->Ln(10);

        // CERTIFICATE INFO
        $pdf->SetFont('Arial','B',12);

        $pdf->Cell(60,10,'Certificate No:',0,0);
        $pdf->Cell(0,10,$appid,0,1);

        $pdf->Cell(60,10,'Issue Date:',0,0);
        $pdf->Cell(0,10,date("d-m-Y"),0,1);

        $pdf->Ln(20);

        $pdf->Cell(0,10,'Authorized Signature',0,1,'R');

        // SAVE PDF
        $folder = "../admin_panel/uploads/";
        if(!file_exists($folder)){
            mkdir($folder,0777,true);
        }

        $pdf_file = $folder."Birth_".$appid.".pdf";
        $pdf->Output('F',$pdf_file);

        // ===== EMAIL SEND =====
        $mail = new PHPMailer(true);

        try{
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'bodaliyadhvani@gmail.com';
            $mail->Password = 'hpvy thoh rgyg ppre';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('bodaliyadhvani@gmail.com','Navsari Municipal Corporation');
            $mail->addAddress($email,$fullname);

            $mail->isHTML(true);

            $mail->Subject = "Birth Certificate Approved - NMC";

            $mail->Body = "
            <div style='font-family:Arial'>
            <h2 style='color:#0d3b66'>Navsari Municipal Corporation</h2>
            <hr>

            <p>Dear <b>$fullname</b>,</p>

            <p>Your Birth Certificate application has been <b style='color:green'>Approved</b>.</p>

            <p><b>Application ID:</b> $appid</p>

            <p>Your certificate is attached with this email.</p>

            <br>

            <p>Thank You,<br>
            <b>Navsari Municipal Corporation</b></p>
            </div>
            ";

            $mail->addAttachment($pdf_file);

            $mail->send();

        } catch (Exception $e) {
            // ignore error
        }

    }

    // =========================
    // ❌ REJECT CASE
    // =========================
    if($status == "Rejected"){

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
            $mail->addAddress($email,$fullname);

            $mail->isHTML(true);

            $mail->Subject = "Birth Certificate Application Rejected";

            $mail->Body = "
            <h3 style='color:red'>Application Rejected</h3>
            <p>Dear $fullname,</p>
            <p>Your Birth Certificate application has been rejected.</p>
            <p><b>Application ID:</b> $appid</p>
            <p>Please contact office for more details.</p>
            <br>
            <p>Navsari Municipal Corporation</p>
            ";

            $mail->send();

        } catch (Exception $e) {}
    }

    header("Location: birth_applications.php");
}
?>