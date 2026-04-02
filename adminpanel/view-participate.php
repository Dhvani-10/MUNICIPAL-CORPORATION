<?php
$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

/* ---- FETCH ONLY APPROVED USERS ---- */

$query = "SELECT p.*, e.title 
          FROM event_participants p
          JOIN events e ON p.event_id = e.id
          WHERE p.status='Approved'
          ORDER BY p.created_at DESC";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Admin - Approved Participants</title>

<style>

body{
    font-family: 'Segoe UI', sans-serif;
    background:#f1f5f9;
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
    background:#ffffff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

table thead{
    background:#0f172a;
    color:#fff;
}

table th{
    padding:12px;
    text-align:left;
    font-size:14px;
}

table td{
    padding:12px;
    border-bottom:1px solid #e5e7eb;
    font-size:14px;
}

table tr:hover{
    background:#f9fafb;
}

/* Approved Badge */

.badge-approved{
    background:#166534;
    color:#ffffff;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

/* No Data */

.no-data{
    text-align:center;
    padding:20px;
    color:#888;
}

</style>

</head>

<body>
    <?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<div class="main-container">

<div class="page-title">
Admin Panel – Approved Participants List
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
    <th>Approved Date</th>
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
    <span class="badge-approved">Approved</span>
</td>

<td>
    <?php echo date("d-m-Y", strtotime($row['created_at'])); ?>
</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="7" class="no-data">
No Approved Participants Found
</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

</body>
</html>