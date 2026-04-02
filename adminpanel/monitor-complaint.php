<?php
$conn = mysqli_connect("localhost","root","","nmc");

/* ===== Fetch All Complaints ===== */
$query = mysqli_query($conn,"
SELECT complaints.*, departments.dept_name
FROM complaints
JOIN departments ON complaints.department_id = departments.id
ORDER BY complaints.id DESC
");

/* ===== Total Count ===== */
$count_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM complaints");
$total = mysqli_fetch_assoc($count_query)['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - All Complaints</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
    margin:0;
}

.container{
    margin-left:240px;
    padding:40px;
}

h2{
    color:#1c3b57;
}

.total-box{
    background:#fff;
    padding:12px 18px;
    display:inline-block;
    border-radius:6px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    margin-bottom:20px;
    font-weight:bold;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
}

th{
    background:#1c3b57;
    color:#fff;
    padding:12px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f1f5f9;
}

/* Status Colors */
.pending{ color:orange; font-weight:bold; }
.approved{ color:green; font-weight:bold; }
.rejected{ color:red; font-weight:bold; }
.inprogress{ color:#007bff; font-weight:bold; }
.completed{ color:purple; font-weight:bold; }

</style>
</head>
<body>

<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<div class="container">

<h2>All Complaints</h2>

<table>
<tr>
<th>ID</th>
<th>Full Name</th>
<th>Mobile</th>
<th>Department</th>
<th>Subject</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)) { 

$status_class = strtolower(str_replace(" ","",$row['status']));
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['mobile']; ?></td>
<td><?php echo $row['dept_name']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td class="<?php echo $status_class; ?>">
    <?php echo $row['status']; ?>
</td>
<td><?php echo $row['created_at']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>