<?php

require('fpdf/fpdf.php');

/* ✅ PHPMailer */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'email/vendor/PHPMailer/src/PHPMailer.php';
require 'email/vendor/PHPMailer/src/SMTP.php';
require 'email/vendor/PHPMailer/src/Exception.php';

/* DATABASE */
$conn = mysqli_connect("localhost","root","","nmc");

/* GET DATA */
$name = $_GET['name'];
$subject = $_GET['subject'];
$date = $_GET['date'];
$email = $_GET['email'];

/* GET COMPLAINT ID */
$result = mysqli_query($conn,"SELECT id FROM complaints WHERE subject='$subject' AND created_at='$date' LIMIT 1");
$row = mysqli_fetch_assoc($result);
$complaint_id = "CMP".$row['id'];

/* VERIFY CODE */
$verify_code = "NMC-".rand(10000,99999);

/* PDF */
$pdf = new FPDF();
$pdf->AddPage();

/* LOGO */
$pdf->Image('assets/img/logo.png',10,8,25);

/* HEADER */
$pdf->SetFont('Arial','B',18);
$pdf->SetTextColor(0,51,102);
$pdf->Cell(0,10,'NAVSARI MUNICIPAL CORPORATION',0,1,'C');

$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,8,'Citizen Complaint Acknowledgement Receipt',0,1,'C');

$pdf->Ln(5);
$pdf->Cell(0,0,'','T',1);
$pdf->Ln(10);

/* ID */
$pdf->SetFont('Arial','B',12);
$pdf->Cell(140,10,'',0,0);
$pdf->SetFillColor(240,240,240);
$pdf->Cell(50,10,'Complaint ID: '.$complaint_id,1,1,'C',true);

$pdf->Ln(10);

/* DETAILS */
$pdf->SetFont('Arial','B',13);
$pdf->Cell(0,10,'Complaint Details',0,1);

$pdf->SetFont('Arial','',12);
$pdf->Cell(60,10,'Citizen Name',1,0);
$pdf->Cell(120,10,$name,1,1);

$pdf->Cell(60,10,'Complaint Subject',1,0);
$pdf->Cell(120,10,$subject,1,1);

$pdf->Cell(60,10,'Complaint Date',1,0);
$pdf->Cell(120,10,$date,1,1);

$pdf->Ln(10);

/* NOTE */
$pdf->SetFont('Arial','I',11);
$pdf->MultiCell(0,7,'This receipt confirms that the citizen complaint has been successfully submitted.');

$pdf->Ln(10);

/* VERIFY */
$pdf->SetFont('Arial','B',12);
$pdf->Cell(120,10,'',0,0);
$pdf->Cell(60,10,'Verification Code',1,1,'C');
$pdf->Cell(120,10,'',0,0);
$pdf->Cell(60,10,$verify_code,1,1,'C');

/* FOOTER */
$pdf->Ln(15);
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,8,'Generated on: '.date("d-m-Y H:i:s"),0,1,'C');

/* SAVE FILE */
$file = "temp_".$complaint_id.".pdf";
$pdf->Output("F",$file);

/* ========================= */
/* ✅ SMTP EMAIL SEND */
/* ========================= */

$mail = new PHPMailer(true);

try {
    
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    /* 🔴 YOUR EMAIL CONFIG */
    $mail->Username   = 'bodaliyadhvani@gmail.com';   // 👈 your gmail
    $mail->Password   = 'hpvy thoh rgyg ppre';    // 👈 app password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    /* FROM */
    $mail->setFrom('bodaliyadhvani@gmail.com', 'NMC Portal');

    /* TO */
    $mail->addAddress($email, $name);

    /* ATTACH */
    $mail->addAttachment($file);

    /* CONTENT */
    $mail->isHTML(true);
    $mail->Subject = 'Complaint Receipt - '.$complaint_id;
    $mail->Body    = "
    <h3>Dear $name,</h3>
    <p>Your complaint has been successfully registered.</p>
    <p>Please find your receipt attached.</p>
    <br>
    <b>Navsari Municipal Corporation</b>
    ";

    $mail->send();

} catch (Exception $e) {
    // optional: echo error
}

/* DOWNLOAD */
$pdf->Output('D','Complaint_'.$complaint_id.'.pdf');

/* DELETE FILE */
unlink($file);

?>