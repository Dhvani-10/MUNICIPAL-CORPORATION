<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM suggestions WHERE id='$id'");
    echo "<script>alert('Suggestion Deleted'); window.location='view_suggestion.php';</script>";
}

$result = mysqli_query($conn,"SELECT * FROM suggestions ORDER BY id DESC");
?>

<html>
<head>
<title>View Suggestions</title>

<style>
body{
    font-family: Arial;
    background:#f4f7fb;
}

/* HEADING */
h2{
    text-align:center;
    margin-top:20px;
}

/* TABLE */
table{
    width:90%;
    margin:20px auto;
    border-collapse:collapse;
    background:white;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

th{
    background:#007bff;
    color:white;
}

td, th{
    padding:12px;
    text-align:center;
    border:1px solid #ddd;
}

/* DELETE BUTTON */
.delete{
    color:red;
    font-weight:bold;
}

.delete:hover{
    text-decoration:underline;
}
</style>

</head>

<body>

<?php include("includes/header.php"); ?>
<?php include("includes/slider.php"); ?>

<h2>All Suggestions</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Message</th>
<th>Action</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['message']; ?></td>

<td>
<a href="view_suggestion.php?delete=<?php echo $row['id']; ?>" 
   onclick="return confirm('Are you sure to delete?');"
   class="delete">
   Delete
</a>
</td>

</tr>

<?php
    }
} else {
    echo "<tr><td colspan='5'>No Suggestions Found</td></tr>";
}
?>

</table>

<?php include("includes/footer.php"); ?>

</body>
</html>