<?php
session_start();
$conn = mysqli_connect("localhost","root","","nmc");

if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please Login First'); window.location='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

$res = mysqli_query($conn,"SELECT * FROM taxes WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<?php include("csslink.php"); ?> 
<title>My Taxes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>


a, a:hover {
    text-decoration: none !important;
}


.breadcrumbs a {
    color: #f4b400 !important;
}


h3 {
    font-weight: bold;
    color: #333;
    margin-bottom: 20px;
}


h3::after {
    content: "";
    width: 60px;
    height: 3px;
    background: #f4b400;
    display: block;
    margin: 8px auto;
}


.table {
    border-radius: 8px;
    overflow: hidden;
}


.table th {
    background-color: #f4b400;
    color: #000;
    text-transform: uppercase;
}


.table td {
    background-color: #f9f9f9;
}


.table tr:hover td {
    background-color: #fff3cd;
    transition: 0.3s;
}


.btn-success {
    background-color: #f4b400;
    border: none;
    color: black;
}

.btn-success:hover {
    background-color: #e0a800;
    color: black;
}

</style>

</head>
  
<body>

<?php include("header.php"); ?> 

<main class="main">


<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
  <div class="container position-relative">
    <h1>Taxes</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="mainhome.php">Home</a></li>
        <li class="current">Show Taxes</li>
      </ol>
    </nav>
  </div>
</div>

<div class="container mt-5">
<h3 class="text-center">My Tax Details</h3>

<table class="table table-bordered text-center mt-4">
<tr>
<th>Tax Type</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?php echo $row['tax_types']; ?></td>
<td><?php echo $row['amount']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>
<?php if($row['status']=="unpaid"){ ?>
<a href="pay.php?tax_id=<?php echo $row['id']; ?>" class="btn btn-success">
Pay Now
</a>
<?php } else { echo "<span style='color:green;font-weight:bold;'>Paid</span>"; } ?>
</td>

</tr>
<?php } ?>

</table>

</div>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>

</main>
</body>
</html>