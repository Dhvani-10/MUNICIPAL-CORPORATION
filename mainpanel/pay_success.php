<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php
session_start();
$conn = mysqli_connect("localhost","root","","nmc");

// INCLUDE
require_once('email/vendor/PHPMailer/src/PHPMailer.php');
require_once('email/vendor/PHPMailer/src/SMTP.php');
require_once('email/vendor/PHPMailer/src/Exception.php');
require_once('tcpdf/tcpdf.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// VALUES
$status = $_POST["status"] ?? "";
$firstname = $_POST["firstname"] ?? "";
$amount = $_POST["amount"] ?? "";
$txnid = $_POST["txnid"] ?? "";
$email = $_POST["email"] ?? "";

// tax_id
$tax_id = $_POST['udf1'] ?? $_SESSION['tax_id'] ?? "";

// FETCH
$tax_data = mysqli_query($conn,"SELECT * FROM taxes WHERE id='$tax_id'");
$tax = mysqli_fetch_assoc($tax_data);

// MAIN
if($status == "success" && $tax_id != ""){

    mysqli_query($conn,"UPDATE taxes SET status='paid' WHERE id='$tax_id'");

    // ===== PDF DESIGN =====
    $pdf = new TCPDF();
    $pdf->AddPage();

$html = "
<div style='border:2px solid #0d3b66;padding:15px;border-radius:10px'>

    <!-- HEADER -->
    <table width='100%'>
        <tr>
            
            <td width='80%' style='text-align:center;'>
                <h2 style='color:#0d3b66;margin:0;'>Navsari Municipal Corporation</h2>
                <span style='font-size:12px;'>Government of Gujarat</span><br>
                <span style='font-size:12px;'>www.navsarimunicipal.org</span>
            </td>
        </tr>
    </table>

    <hr>

    <!-- TITLE -->
    <h3 style='text-align:center;background:#0d3b66;color:white;padding:5px;border-radius:5px'>
        PAYMENT RECEIPT
    </h3>

    <!-- DETAILS -->
    <table cellpadding='8' border='1' style='width:100%;font-size:13px;border-collapse:collapse'>
        <tr style='background:#f2f2f2'>
            <td><b>Name</b></td>
            <td>$firstname</td>
        </tr>
        <tr>
            <td><b>Email</b></td>
            <td>$email</td>
        </tr>
        <tr style='background:#f2f2f2'>
            <td><b>Tax Type</b></td>
            <td>".$tax['tax_types']."</td>
        </tr>
        <tr>
            <td><b>Amount Paid</b></td>
            <td><b>INR $amount</b></td>
        </tr>
        <tr style='background:#f2f2f2'>
            <td><b>Transaction ID</b></td>
            <td>$txnid</td>
        </tr>
        <tr>
            <td><b>Status</b></td>
            <td style='color:green;font-weight:bold;'>SUCCESS</td>
        </tr>
        <tr style='background:#f2f2f2'>
            <td><b>Date</b></td>
            <td>".date('d-m-Y H:i:s')."</td>
        </tr>
    </table>

    <br>

    <!-- FOOTER -->
    <p style='text-align:center;font-size:12px;color:gray'>
        This is a computer generated receipt. No signature required.
    </p>

    <p style='text-align:center;font-size:12px;color:#0d3b66'>
        Thank you for paying your Property Tax 
    </p>

</div>
";

    $pdf->writeHTML($html);

    // PATH
    $folder = __DIR__ . "/receipts/";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $file = $folder . "receipt_" . $txnid . ".pdf";
    $pdf->Output($file, 'F');

    // ===== EMAIL =====
    $mail = new PHPMailer(true);

    try{
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'bodaliyadhvani@gmail.com';
        $mail->Password = 'hpvy thoh rgyg ppre';

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->SMTPDebug = 0;

        $mail->setFrom('bodaliyadhvani@gmail.com', 'Municipal Corporation');
        $mail->addAddress($email, $firstname);

        $mail->isHTML(true);
        $mail->Subject = "Payment Successful";

        $mail->Body = "
        <h3>Hello $firstname,</h3>
        <p>Your <b>Property Tax Payment</b> is successfully completed ✅</p>
        <p><b>Amount:</b> INR $amount</p>
        <p><b>Transaction ID:</b> $txnid</p>
        <br>
        <p>📄 Receipt attached</p>
        ";

        $mail->addAttachment($file);

        if($mail->send()){
            echo "<script>alert('✅ Email Sent Successfully');</script>";
        }else{
            echo "<script>alert('❌ Email Failed');</script>";
        }

    }catch(Exception $e){
        echo "Mailer Error: " . $mail->ErrorInfo;
    }
}
?>

<html>
<head>
<title>Payment Success</title>

<style>
.success-card{
    max-width:500px;
    margin:auto;
    margin-top:50px;
    padding:30px;
    border-radius:15px;
    box-shadow:0 0 20px rgba(0,0,0,0.1);
    text-align:center;
    background:#fff;
}
.success-icon{
    font-size:60px;
    color:green;
}
</style>

</head>

<body style="background:#f4f6f9;">

<div class="success-card">

<div class="success-icon">✔</div>

<h2 class="text-success mt-2">Payment Successful</h2>

<hr>

<p><b>Status:</b> <?php echo $status; ?></p>
<p><b>Transaction ID:</b> <?php echo $txnid; ?></p>
<p><b>Name:</b> <?php echo $firstname; ?></p>
<p><b>Email:</b> <?php echo $email; ?></p>
<p><b>Amount Paid:</b> INR <?php echo $amount; ?></p>
<p><b>Payment For:</b> Property Tax Payment</p>

<form action="../mainpanel/mainhome.php" method="post">
    <button class="btn btn-primary mt-3">Go To Home</button>
</form>

</div>

</body>
</html>