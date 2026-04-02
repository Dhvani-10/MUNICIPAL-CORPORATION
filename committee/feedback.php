<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $del = mysqli_query($conn,"DELETE FROM feedback WHERE id='$id'");
    
    if($del){
        echo "<script>alert('Feedback Deleted Successfully'); window.location='feedback.php';</script>";
    } else {
        die("Delete Error: " . mysqli_error($conn));
    }
}

// FETCH DATA
$query = "SELECT * FROM feedback ORDER BY id DESC";
$result = mysqli_query($conn,$query);

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}
?>

<html>
<head>
<title>Feedback Management</title>

<style>
body{
    font-family: Arial;
    background:#f4f7fb;
}

/* TITLE */
.page-title{
    text-align:center;
    margin:20px;
}

/* CARD */
.card-box{
    width:95%;
    margin:auto;
    background:#ffffff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.06);
    border-left:5px solid #2563eb;
}

/* TABLE */
.table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

.table thead{
    background:#2563eb;
    color:white;
}

.table th, .table td{
    padding:12px;
    text-align:center;
}

.table tbody tr{
    border-bottom:1px solid #e5e7eb;
}

/* DELETE BUTTON */
.btn-danger{
    background:#ef4444;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
}

.btn-danger:hover{
    background:#dc2626;
}
</style>

</head>

<body>

<?php include("includes/header.php"); ?>
<?php include("includes/slider.php"); ?>

<h2 class="page-title">User Feedback</h2>

<div class="card-box">

<table class="table">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Subject</th>
<th>Message</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['message']; ?></td>

<td>
<a href="feedback.php?delete=<?php echo $row['id']; ?>" 
   class="btn-danger"
   onclick="return confirm('Delete this feedback?')">
   Delete
</a>
</td>
</tr>

<?php
    }
} else {
    echo "<tr><td colspan='6'>No Feedback Available</td></tr>";
}
?>

</tbody>
</table>

</div>

<?php include("includes/footer.php"); ?>
</body>
</html>