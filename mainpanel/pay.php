<?php
session_start();
$conn = mysqli_connect("localhost","root","","nmc");

// LOGIN CHECK
if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please Login First'); window.location='login.php';</script>";
    exit();
}

$tax_id = $_GET['tax_id'];

// FETCH DATA
$data = mysqli_query($conn,"
SELECT taxes.*, register.username, register.email, register.contact 
FROM taxes 
JOIN register ON taxes.user_id = register.id 
WHERE taxes.id='$tax_id'
");

$tax = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Pay Tax</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<h3 class="text-center">Tax Payment</h3>

<!-- USER DETAILS -->
<p><b>Name:</b> <?php echo $tax['username']; ?></p>
<p><b>Email:</b> <?php echo $tax['email']; ?></p>
<p><b>Mobile:</b> <?php echo $tax['contact']; ?></p>

<hr>

<!-- TAX DETAILS -->
<p><b>Tax Type:</b> <?php echo $tax['tax_types']; ?></p>
<p><b>Amount:</b> ₹ <?php echo $tax['amount']; ?></p>

<hr>

<!-- 🔥 PAY FORM -->
<form action="payu_payment.php" method="post">

<input type="hidden" name="amount" value="<?php echo $tax['amount']; ?>">
<input type="hidden" name="name" value="<?php echo $tax['username']; ?>">
<input type="hidden" name="email" value="<?php echo $tax['email']; ?>">

<!-- 🔥 MOST IMPORTANT FIX -->
<input type="hidden" name="tax_id" value="<?php echo $tax_id; ?>">

<div class="text-center">
<button type="submit" class="btn btn-primary">
Proceed to Pay
</button>
</div>

</form>

</div>
</div>

</body>
</html>