<?php
$conn = mysqli_connect("localhost","root","","nmc");

// ✅ PHPMailer include (ADD KIYA)
require '../mainpanel/email/vendor/PHPMailer/src/PHPMailer.php';
require '../mainpanel/email/vendor/PHPMailer/src/SMTP.php';
require '../mainpanel/email/vendor/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$dept_id = $_GET['dept_id'];

/* =======================
   STATUS UPDATE CODE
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
    elseif($action == "progress"){
        $status = "In Progress";
    }
    elseif($action == "complete"){
        $status = "Completed";
    }

    // ✅ GET USER EMAIL (ADD KIYA)
    $getData = mysqli_fetch_assoc(mysqli_query($conn,"SELECT full_name,email FROM complaints WHERE id='$id'"));
    $user_email = $getData['email'];
    $user_name = $getData['full_name'];

    // UPDATE STATUS
    mysqli_query($conn,"UPDATE complaints SET status='$status' WHERE id='$id'");

    // ✅ EMAIL SEND (ADD KIYA)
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
        $mail->addAddress($user_email, $user_name);

        // ✅ Different message based on status
        if($status == "Approved"){
            $msg = "Your complaint has been approved.";
        }
        elseif($status == "Rejected"){
            $msg = "Your complaint has been rejected.";
        }
        elseif($status == "In Progress"){
            $msg = "Your complaint is currently in process.";
        }
        elseif($status == "Completed"){
            $msg = "Your complaint has been successfully resolved.";
        }

        $mail->Subject = "Complaint Status Updated";
        $mail->Body = "Dear $user_name,\n\n$msg\n\nThank you,\nNMC Team";

        $mail->send();

    } catch (Exception $e) {
        // agar mail fail ho to bhi system rukega nahi
    }

    header("Location: ".$_SERVER['PHP_SELF']."?dept_id=".$dept_id);
    exit();
}

/* =======================
   FETCH DATA
======================= */

$query = mysqli_query($conn,"
SELECT complaints.*, departments.dept_name 
FROM complaints 
JOIN departments ON complaints.department_id = departments.id 
WHERE department_id='$dept_id'
ORDER BY id DESC
");

$dept_name = mysqli_fetch_assoc(mysqli_query($conn,"SELECT dept_name FROM departments WHERE id='$dept_id'"))['dept_name'];
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $dept_name; ?> Complaints</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    margin:0;
}

.container{
    width:95%;
    margin:30px auto;
    margin-left:240px;
}

h2{
    margin-bottom:20px;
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

tr:hover{
    background:#f1f1f1;
}

.pending{color:orange;font-weight:bold;}
.approved{color:green;font-weight:bold;}
.rejected{color:red;font-weight:bold;}
.inprogress{color:#007bff;font-weight:bold;}
.completed{color:purple;font-weight:bold;}

.action-btn{
    padding:5px 8px;
    border:none;
    border-radius:4px;
    color:white;
    cursor:pointer;
    font-size:12px;
    text-decoration:none;
}

.btn-approve{background:green;}
.btn-reject{background:red;}
.btn-progress{background:#007bff;}
.btn-complete{background:purple;}

.back-btn{
    display:inline-block;
    margin-bottom:15px;
    background: linear-gradient(135deg, #2563eb, #1e40af);
    color:white;
    padding:10px 18px;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
    font-weight:500;
    transition:0.3s;
}

.back-btn:hover{
    background: linear-gradient(135deg, #1e40af, #1e3a8a);
    transform: translateY(-2px);
}

</style>

</head>
<body>

<?php include 'includes/header.php'; ?>
<?php include 'includes/slider.php'; ?>

<div class="container">

<!-- ✅ BETTER LOOKING BUTTON -->
<a href="complaint-dashboard.php" class="back-btn">
← Back to Dashboard
</a>


<h2><?php echo $dept_name; ?> - Complaints</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Mobile</th>
<th>Location</th>
<th>Subject</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ 

$status_class = strtolower(str_replace(" ","",$row['status']));
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['mobile']; ?></td>
<td><?php echo $row['location']; ?></td>
<td><?php echo $row['subject']; ?></td>

<td class="<?php echo $status_class; ?>">
<?php echo $row['status']; ?>
</td>

<td>

<a class="action-btn btn-approve" 
href="?dept_id=<?php echo $dept_id; ?>&action=approve&id=<?php echo $row['id']; ?>">
Approve</a>

<a class="action-btn btn-reject" 
href="?dept_id=<?php echo $dept_id; ?>&action=reject&id=<?php echo $row['id']; ?>">
Reject</a>

<a class="action-btn btn-progress" 
href="?dept_id=<?php echo $dept_id; ?>&action=progress&id=<?php echo $row['id']; ?>">
In Progress</a>

<a class="action-btn btn-complete" 
href="?dept_id=<?php echo $dept_id; ?>&action=complete&id=<?php echo $row['id']; ?>">
Complete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>