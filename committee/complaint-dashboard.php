<?php
$conn = mysqli_connect("localhost","root","","nmc");

$dept_query = mysqli_query($conn,"SELECT * FROM departments WHERE status='Active'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Department Complaints</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
}

.container{
    width:90%;
    margin:40px auto;
}

.title{
    font-size:22px;
    margin-bottom:30px;
    font-weight:bold;
}

.grid{
    display:grid;
    grid-template-columns: repeat(auto-fill,minmax(250px,1fr));
    gap:20px;
}

.box{
    background:white;
    padding:30px;
    text-align:center;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
    text-decoration:none;
    color:black;
}

.box:hover{
    transform:translateY(-5px);
    background:#2c3e50;
    color:white;
}

.count{
    font-size:28px;
    font-weight:bold;
    margin-top:10px;
}
</style>

</head>
<body>
    
<?php include 'includes/header.php'; ?>
<?php include 'includes/slider.php'; ?>

<div class="container">

<div class="title">Department Wise Complaints</div>

<div class="grid">

<?php while($dept = mysqli_fetch_assoc($dept_query)){

$dept_id = $dept['id'];

$count_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM complaints WHERE department_id='$dept_id'");
$count = mysqli_fetch_assoc($count_query)['total'];
?>

<a href="view-complaint.php?dept_id=<?php echo $dept_id; ?>" class="box">

<h3><?php echo $dept['dept_name']; ?></h3>

<div class="count"><?php echo $count; ?></div>
<p>Total Complaints</p>

</a>

<?php } ?>

</div>

</div>

</body>
</html>