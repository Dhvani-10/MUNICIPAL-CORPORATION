<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Database Connection Failed");
}

/* DELETE USER */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    $delete = mysqli_query($conn,"DELETE FROM register WHERE id=$id");

    if($delete){
        echo "<script>alert('User Deleted Successfully!'); window.location='user.php';</script>";
    }else{
        echo "<script>alert('Error Deleting User!'); window.location='user.php';</script>";
    }
}

/* BLOCK USER */
if(isset($_GET['block'])){
    $id = intval($_GET['block']);

    $block = mysqli_query($conn,"UPDATE register SET status='blocked' WHERE id=$id");

    if($block){
        echo "<script>alert('User Blocked Successfully!'); window.location='user.php';</script>";
    }else{
        echo "<script>alert('Error Blocking User!'); window.location='user.php';</script>";
    }
}

/* UNBLOCK USER */
if(isset($_GET['unblock'])){
    $id = intval($_GET['unblock']);

    $unblock = mysqli_query($conn,"UPDATE register SET status='active' WHERE id=$id");

    if($unblock){
        echo "<script>alert('User Unblocked Successfully!'); window.location='user.php';</script>";
    }else{
        echo "<script>alert('Error Unblocking User!'); window.location='user.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>

<style>
body{
    font-family: Arial;
    background: #ffffff;
    padding: 30px;
    color: black;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse: collapse;
    background:  #ffffff;
    color:black;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

th{
    background:#2a5298;
    color:white;
    padding:14px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f2f2f2;
}

button{
    padding:7px 14px;
    border:none;
    cursor:pointer;
    border-radius:6px;
    font-weight:bold;
    transition:0.3s;
}

.delete-btn{
    background:#e74c3c;
    color:white;
}

.delete-btn:hover{
    background:#c0392b;
}

.block-btn{
    background:#f39c12;
    color:white;
}

.block-btn:hover{
    background:#d68910;
}

.unblock-btn{
    background:#27ae60;
    color:white;
}

.unblock-btn:hover{
    background:#1e8449;
}

.status-active{
    color:green;
    font-weight:bold;
}

.status-blocked{
    color:red;
    font-weight:bold;
}
</style>
</head>

<body>

<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<h2>Manage Users</h2>

<table>
<tr>
    <th>ID</th>
    <th>Register Date</th>
    <th>Username</th>
    <th>Contact</th>
    <th>Email</th>
    <th>Address</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM register");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo date("d-m-Y",strtotime($row['regdate'])); ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['contact']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['address']; ?></td>

<td>
<?php
if($row['status'] == 'active'){
    echo "<span class='status-active'>Active</span>";
}else{
    echo "<span class='status-blocked'>Blocked</span>";
}
?>
</td>

<td>

<?php if($row['status'] == 'active'){ ?>
    <a href="user.php?block=<?php echo $row['id']; ?>" 
       onclick="return confirm('Are you sure to block this user?')">
        <button class="block-btn">Block</button>
    </a>
<?php } else { ?>
    <a href="user.php?unblock=<?php echo $row['id']; ?>" 
       onclick="return confirm('Are you sure to unblock this user?')">
        <button class="unblock-btn">Unblock</button>
    </a>
<?php } ?>

<a href="user.php?delete=<?php echo $row['id']; ?>" 
   onclick="return confirm('Are you sure to delete this user?')">
    <button class="delete-btn">Delete</button>
</a>

</td>
</tr>

<?php } ?>
</table>

</body>
</html>