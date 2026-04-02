<?php 
session_start();
include("header.php"); 
?>

<html>
<head>
<?php include("csslink.php"); ?> 

<style>

.profile-section{
margin-top:80px;
margin-bottom:60px;
padding:30px 40px 80px 40px;
background:#f4f6f8;
position:relative;
transition:0.4s;
}

.profile-section.shift{
padding-left:300px;
}

.profile-card{
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 15px rgba(0,0,0,0.1);
position:relative;
}

.profile-title{
font-size:28px;
font-weight:bold;
margin-bottom:20px;
color:#364d59;
}

.profile-table td{
padding:10px;
font-size:16px;
}

.profile-table tr:nth-child(even){
background:#f2f2f2;
}

.complaint-title{
margin-top:40px;
font-size:24px;
font-weight:bold;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

table th{
background:#feb900;
color:white;
padding:10px;
text-align:center;
}

table td{
padding:10px;
border-bottom:1px solid #ddd;
text-align:center;
}

.progress-box{
width:100%;
background:#eee;
height:18px;
border-radius:20px;
overflow:hidden;
}

.progress-bar{
height:100%;
color:white;
font-size:12px;
text-align:center;
line-height:18px;
}

.pending{ background:#ffc107;width:25%; }
.approved{ background:#28a745;width:50%; }
.rejected{ background:#dc3545;width:100%; }
.inprocess{ background:#007bff;width:75%; }
.completed{ background:#006400;width:100%; }

#sidebarToggle{
position:absolute;
top:20px;
left:10px;
background:#364d59;
color:white;
padding:10px 12px;
cursor:pointer;
border-radius:5px;
font-size:20px;
z-index:5;
}

#sidebar{
position:absolute;
top:0;
left:-260px;
width:250px;
height:100%;
background:white;
box-shadow:2px 0 10px rgba(0,0,0,0.2);
transition:0.4s;
padding:20px;
overflow-y:auto;
}

#sidebar.active{ left:0; }

#sidebar h3{
margin-bottom:20px;
color:#364d59;
border-bottom:1px solid #ddd;
padding-bottom:10px;
}

#sidebar button{
width:100%;
padding:12px;
margin-bottom:10px;
border:none;
border-radius:5px;
background:#364d59;
color:white;
font-size:16px;
cursor:pointer;
transition:0.3s;
}

#sidebar button:hover{ background:#2a3b45; }

#sidebar button.delete-btn{ background:red; }

#mainForms{ margin-top:30px;display:none; }

#mainForms input{
width:100%;
padding:10px;
margin-bottom:10px;
border:1px solid #ccc;
border-radius:5px;
}

#mainForms button{
padding:10px 20px;
border:none;
border-radius:5px;
background:#364d59;
color:white;
cursor:pointer;
}

#mainForms button.delete-btn{ background:red; }

</style>
</head>    

<body>

<main class="main">

<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
<div class="container position-relative">
<h1>Profile</h1>

<nav class="breadcrumbs">
<ol>
<li><a href="mainhome.php">Home</a></li>
<li class="current">Profile</li>
</ol>
</nav>

</div>
</div>

<?php

$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
die("Connection Failed");
}

if(!isset($_SESSION['username'])){
header("location:login.php");
exit();
}

$username = $_SESSION['username'];

$user = mysqli_query($conn,"SELECT * FROM register WHERE username='$username'");
$u = mysqli_fetch_assoc($user);

if(isset($_POST['update_profile'])){

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$address = $_POST['address'];

mysqli_query($conn,"UPDATE register SET fullname='$fullname', email='$email', contact='$contact', address='$address' WHERE username='$username'");

echo "<script>alert('Profile Updated Successfully');window.location='profile.php';</script>";

}

if(isset($_POST['delete_account'])){

mysqli_query($conn,"DELETE FROM register WHERE username='$username'");

session_destroy();

echo "<script>alert('Account Deleted');window.location='login.php';</script>";

}

$complaints = mysqli_query($conn,"SELECT subject,status,created_at FROM complaints WHERE full_name='".$u['fullname']."'");

?>

<div class="container profile-section">

<div id="sidebarToggle">&#9776;</div>

<div id="sidebar">

<h3>Account Options</h3>

<button data-form="edit">Edit Profile</button>
<button data-form="complaint">My Complaints</button>
<button data-form="delete" class="delete-btn">Delete Account</button>

</div>

<div class="profile-card">

<div class="profile-title">My Profile</div>

<table class="profile-table">

<tr><td><b>Full Name</b></td><td><?php echo $u['fullname']; ?></td></tr>
<tr><td><b>Username</b></td><td><?php echo $u['username']; ?></td></tr>
<tr><td><b>Email</b></td><td><?php echo $u['email']; ?></td></tr>
<tr><td><b>Contact</b></td><td><?php echo $u['contact']; ?></td></tr>
<tr><td><b>Address</b></td><td><?php echo $u['address']; ?></td></tr>

</table>

<div id="complaintSection" style="display:none;">

<div class="complaint-title">My Complaint Status</div>

<table>

<tr>
<th>Complaint</th>
<th>Status</th>
<th>Date</th>
<th>Proof</th>
</tr>

<?php

if(mysqli_num_rows($complaints)>0){

while($c=mysqli_fetch_assoc($complaints)){

$status=strtolower($c['status']);

if($status=="pending"){
$progress="<div class='progress-box'><div class='progress-bar pending'>Pending</div></div>";
}
elseif($status=="approved"){
$progress="<div class='progress-box'><div class='progress-bar approved'>Approved</div></div>";
}
elseif($status=="rejected"){
$progress="<div class='progress-box'><div class='progress-bar rejected'>Rejected</div></div>";
}
elseif($status=="in progress"){
$progress="<div class='progress-box'><div class='progress-bar inprocess'>In Process</div></div>";
}
elseif($status=="completed"){
$progress="<div class='progress-box'><div class='progress-bar completed'>Completed</div></div>";
}
else{
$progress=$c['status'];
}

?>

<tr>
<td><?php echo $c['subject']; ?></td>
<td><?php echo $progress; ?></td>
<td><?php echo $c['created_at']; ?></td>

<td>
<a href="complaint_pdf.php?email=<?php echo $u['email']; ?>&name=<?php echo urlencode($u['fullname']); ?>&subject=<?php echo urlencode($c['subject']); ?>&date=<?php echo $c['created_at']; ?>&send=1" 
style="background:#28a745;color:white;padding:6px 12px;border-radius:5px;text-decoration:none;">
Download PDF
</a>
</td>

</tr>

<?php

}

}else{

echo "<tr><td colspan='4'>No Complaint Submitted Yet</td></tr>";

}

?>

</table>

</div>

<div id="mainForms"></div>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

$('#sidebarToggle').click(function(){

$('#sidebar').toggleClass('active');
$('.profile-section').toggleClass('shift');

});

var forms={

edit:`<h3>Edit Profile</h3>

<form method="post">

<input type="text" name="fullname" value="<?php echo $u['fullname']; ?>" required>
<input type="email" name="email" value="<?php echo $u['email']; ?>" required>
<input type="text" name="contact" value="<?php echo $u['contact']; ?>" required>
<input type="text" name="address" value="<?php echo $u['address']; ?>" required>

<button type="submit" name="update_profile">Update Profile</button>

</form>`,

delete:`<h3>Delete Account</h3>

<form method="post">

<button type="submit" name="delete_account" class="delete-btn">Delete My Account</button>

</form>`

};

$("#sidebar button").click(function(){

var formType=$(this).data("form");

if(formType=="complaint"){

$("#mainForms").hide();
$("#complaintSection").slideDown();

}
else{

$("#complaintSection").hide();
$("#mainForms").html(forms[formType]).slideDown();

}

});

</script>

</main>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>

</body>
</html>

