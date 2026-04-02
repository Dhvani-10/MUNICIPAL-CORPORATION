<?php
$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

/* ---------- STATUS UPDATE ---------- */
if(isset($_GET['approve'])){
    $id = intval($_GET['approve']);
    mysqli_query($conn,"UPDATE event_participants SET status='Approved' WHERE id=$id");
    header("Location: event-participate.php");
    exit();
}

if(isset($_GET['reject'])){
    $id = intval($_GET['reject']);
    mysqli_query($conn,"UPDATE event_participants SET status='Rejected' WHERE id=$id");
    header("Location: event-participate.php");
    exit();
}

/* ---------- FETCH DATA ---------- */
$query = "SELECT p.*, e.title 
          FROM event_participants p
          JOIN events e ON p.event_id = e.id
          ORDER BY p.created_at DESC";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Committee - Event Participants</title>

<style>

body{
    font-family: 'Segoe UI', sans-serif;
    background:#f4f6f9;
    margin:0;
}

.main-container{
    padding:30px;
}

.page-title{
    font-size:22px;
    font-weight:600;
    margin-bottom:20px;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

table thead{
    background:#1e293b;
    color:#fff;
}

table th{
    padding:12px;
    text-align:left;
    font-size:14px;
}

table td{
    padding:12px;
    border-bottom:1px solid #eee;
    font-size:14px;
}

table tr:hover{
    background:#f9fafb;
}

/* Status Badge - Dark Professional */

.badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    letter-spacing:0.5px;
}

/* Pending */
.badge-pending{
    background:#facc15;
    color:#1f2937;
}

/* Approved - Medium Dark Green */
.badge-approved{
    background:#15803d;
    color:#ffffff;
}

/* Rejected - Medium Dark Red */
.badge-rejected{
    background:#b91c1c;
    color:#ffffff;
}

/* Buttons */

.btn{
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
    font-weight:500;
    margin-right:5px;
}

.btn-approve{
    background:#16a34a;
    color:#fff;
}

.btn-approve:hover{
    background:#15803d;
}

.btn-reject{
    background:#dc2626;
    color:#fff;
}

.btn-reject:hover{
    background:#b91c1c;
}

.no-action{
    color:#aaa;
    font-size:13px;
}

</style>

</head>

<body>
<?php include 'includes/header.php'; ?>
<?php include 'includes/slider.php'; ?>

<div class="main-container">

<div class="page-title">
Committee Panel – Event Participants
</div>

<div class="card">

<table>

<thead>
<tr>
    <th>Event</th>
    <th>Name</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Age</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($result) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['contact']; ?></td>
<td><?php echo $row['age']; ?></td>

<td>
<?php if($row['status']=="Approved"){ ?>
    <span class="badge badge-approved">Approved</span>
<?php } elseif($row['status']=="Rejected"){ ?>
    <span class="badge badge-rejected">Rejected</span>
<?php } else { ?>
    <span class="badge badge-pending">Pending</span>
<?php } ?>
</td>

<td>
<?php if($row['status']=="Pending"){ ?>
    <a href="?approve=<?php echo $row['id']; ?>" class="btn btn-approve">Approve</a>
    <a href="?reject=<?php echo $row['id']; ?>" class="btn btn-reject">Reject</a>
<?php } else { ?>
    <span class="no-action">No Action</span>
<?php } ?>
</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="7" style="text-align:center;">No Registrations Found</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</body>
</html>