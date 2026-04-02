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

/* =======================
   STATUS UPDATE
======================= */

if(isset($_GET['action']) && isset($_GET['id'])){

    $id = $_GET['id'];
    $action = $_GET['action'];

    if($action == "approve"){
        $status = "Approved";
    }
    elseif($action == "reject"){
        $status = "Rejected";
    }

    // GET DATA
    $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM birth_applications WHERE id='$id'"));

    // UPDATE STATUS
    mysqli_query($conn,"UPDATE birth_applications SET status='$status' WHERE id='$id'");

    // =========================
    // ✅ ONLY IF APPROVED
    // =========================
    if($status == "Approved"){

        $fullname = $data['fullname'];
        $dob = $data['dob'];
        $pob = $data['pob'];
        $father = $data['father'];
        $mother = $data['mother'];
        $email = $data['email'];
        $appid = $data['application_id'];

        // ===== PDF =====
        $pdf = new FPDF();
        $pdf->AddPage();

        // Border
        $pdf->Rect(5,5,200,287);

        $pdf->SetFont('Arial','B',18);
        $pdf->Cell(0,10,'Navsari Municipal Corporation',0,1,'C');

        $pdf->Ln(5);

        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0,10,'BIRTH CERTIFICATE',0,1,'C');

        $pdf->Ln(10);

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

        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(60,10,'Certificate No:',0,0);
        $pdf->Cell(0,10,$appid,0,1);

        $pdf->Cell(60,10,'Issue Date:',0,0);
        $pdf->Cell(0,10,date("d-m-Y"),0,1);

        $pdf->Ln(20);
        $pdf->Cell(0,10,'Authorized Signature',0,1,'R');

        // Save PDF
        $folder = "../admin_panel/uploads/";
        if(!file_exists($folder)){
            mkdir($folder,0777,true);
        }

        $pdf_file = $folder."Birth_".$appid.".pdf";
        $pdf->Output('F',$pdf_file);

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

            $mail->setFrom('bodaliyadhvani@gmail.com','NMC');
            $mail->addAddress($email,$fullname);

            $mail->Subject = "Birth Certificate Approved";
            $mail->Body = "Dear $fullname,\n\nYour Birth Certificate has been approved.\nApplication ID: $appid\n\nPlease find attached PDF.\n\nThank You\nNMC";

            $mail->addAttachment($pdf_file);

            $mail->send();

        }catch(Exception $e){
            // ignore error
        }
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

/* =======================
   FETCH DATA
======================= */

$query = mysqli_query($conn,"SELECT * FROM birth_applications ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Birth Applications</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
}

.container{
    width:95%;
    margin:30px auto;
    margin-left:240px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

th{
    background:#34495e;
    color:white;
    padding:12px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

.pending{color:orange;font-weight:bold;}
.approved{color:green;font-weight:bold;}
.rejected{color:red;font-weight:bold;}

.action-btn{
    padding:6px 10px;
    color:white;
    border-radius:4px;
    text-decoration:none;
}

.btn-approve{background:green;}
.btn-reject{background:red;}
</style>

</head>
<body>

<?php include 'includes/header.php'; ?>
<?php include 'includes/slider.php'; ?>

<div class="container">

<h2>Birth Certificate Applications</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>DOB</th>
<th>Place</th>
<th>Mobile</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['dob']; ?></td>
<td><?php echo $row['pob']; ?></td>
<td><?php echo $row['mobile']; ?></td>

<td class="<?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</td>

<td>
<a class="action-btn btn-approve" href="?action=approve&id=<?php echo $row['id']; ?>">Approve</a>
<a class="action-btn btn-reject" href="?action=reject&id=<?php echo $row['id']; ?>">Reject</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>