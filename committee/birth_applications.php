<?php
$conn = mysqli_connect("localhost","root","","nmc");

// Filter (optional)
$status_filter = "";
if(isset($_GET['status'])){
    $status = $_GET['status'];
    $status_filter = "WHERE status='$status'";
}

// Fetch data
$query = mysqli_query($conn,"SELECT * FROM birth_applications $status_filter ORDER BY id DESC");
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

/* Layout */
.container{
    width:95%;
    margin:30px auto;
    margin-left:240px;
}

h2{
    margin-bottom:20px;
}

/* Filter buttons */
.filter-btns{
    margin-bottom:15px;
}

.filter-btns a{
    padding:8px 15px;
    background:#0d6efd;
    color:white;
    border-radius:5px;
    text-decoration:none;
    margin-right:5px;
    font-size:14px;
}

.filter-btns a:hover{
    background:#084298;
}

/* Table */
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

/* Status colors */
.pending{color:orange;font-weight:bold;}
.approved{color:green;font-weight:bold;}
.rejected{color:red;font-weight:bold;}

/* Buttons */
.action-btn{
    padding:6px 10px;
    color:white;
    border-radius:4px;
    text-decoration:none;
    font-size:12px;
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

<!-- FILTER -->
<div class="filter-btns">
    <a href="birth_applications.php">All</a>
    <a href="birth_applications.php?status=Pending">Pending</a>
    <a href="birth_applications.php?status=Approved">Approved</a>
    <a href="birth_applications.php?status=Rejected">Rejected</a>
</div>

<table>

<tr>
<th>ID</th>
<th>App ID</th>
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
<td><?php echo $row['application_id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['dob']; ?></td>
<td><?php echo $row['pob']; ?></td>
<td><?php echo $row['mobile']; ?></td>

<td class="<?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</td>

<td>

<?php if($row['status'] == "Pending"){ ?>

<a class="action-btn btn-approve" 
href="birth_action.php?action=approve&id=<?php echo $row['id']; ?>">
Approve</a>

<a class="action-btn btn-reject" 
href="birth_action.php?action=reject&id=<?php echo $row['id']; ?>">
Reject</a>

<?php } else { ?>

<span>--</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>