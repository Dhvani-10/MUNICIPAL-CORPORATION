<?php
$conn = mysqli_connect("localhost","root","","nmc");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Tax</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}

/* MAIN FIX */
.container{
    margin-left:240px;  /* sidebar space */
    padding:20px;
}

/* CARD */
.card{
    margin-top:40px;
    padding:20px;
    border-radius:15px;
    box-shadow:0px 0px 10px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<div class="container">
<div class="card">

<!-- 🔥 BACK BUTTON -->
<div class="mb-3">
    <a href="payment_dashboard.php" class="btn btn-secondary">
        ⬅ Back to Dashboard
    </a>
</div>

<h3 class="text-center mb-4">Manage Tax</h3>

<table class="table table-bordered text-center">
<tr>
<th>ID</th>
<th>Username</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM register");

while($row=mysqli_fetch_assoc($res)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['email']; ?></td>

<td>
<a href="tax_pay.php?user_id=<?php echo $row['id']; ?>" class="btn btn-primary">
Add Tax
</a>
</td>

</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>