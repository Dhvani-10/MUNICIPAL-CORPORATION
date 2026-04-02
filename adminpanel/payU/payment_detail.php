<?php
$conn = mysqli_connect("localhost","root","","nmc");

$res = mysqli_query($conn,"
SELECT taxes.*, register.email 
FROM taxes 
JOIN register ON taxes.user_id = register.id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Payments</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<!-- 🔥 BACK BUTTON -->
<div class="mb-3">
    <a href="payment_dashboard.php" class="btn btn-secondary">
        ⬅ Back to Dashboard
    </a>
</div>

<div class="container mt-5">
<h2 class="text-center mb-4">All Payment Details</h2>

<table class="table table-bordered text-center">
<tr>
<th>User</th>
<th>Email</th>
<th>Tax</th>
<th>Amount</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['tax_types']; ?></td>
<td>₹ <?php echo $row['amount']; ?></td>

<td>
<?php if($row['status']=="paid"){ ?>
<span class="badge bg-success">Paid</span>
<?php } else { ?>
<span class="badge bg-danger">Unpaid</span>
<?php } ?>
</td>

</tr>
<?php } ?>

</table>

</div>

</body>
</html>