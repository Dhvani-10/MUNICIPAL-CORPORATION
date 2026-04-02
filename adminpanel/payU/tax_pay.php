<?php
$conn = mysqli_connect("localhost","root","","nmc");

$user_id = $_GET['user_id'];

// 👉 selected user fetch
$user_data = mysqli_query($conn,"SELECT * FROM register WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_data);
$username = $user['username'];

if(isset($_POST['submit'])){

    $user_id = $_POST['user_id'];
    $username = $_POST['username'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    $taxes = $_POST['taxes'];

    // 👉 multiple tax → single line
    $tax_list = implode(", ", $taxes);

    mysqli_query($conn,"INSERT INTO taxes(user_id,username,tax_types,amount,due_date,status)
    VALUES('$user_id','$username','$tax_list','$amount','$date','unpaid')");

    // 🔥 ALERT + REDIRECT
    echo "<script>
            alert('Tax Added Successfully');
            window.location='payment_dashboard.php';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Tax</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{ background:#eef2f7; }
.card{
    margin-top:40px;
    padding:25px;
    border-radius:15px;
    box-shadow:0px 0px 10px rgba(0,0,0,0.1);
}
</style>

</head>

<body>
<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card">

<h3 class="text-center mb-4">Add Tax for <?php echo $username; ?></h3>

<form method="POST">

<input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
<input type="hidden" name="username" value="<?php echo $username; ?>">

<!-- TAX CHECKBOX -->
<div class="mb-3">
<label>Select Taxes</label><br>

<input type="checkbox" name="taxes[]" value="Property Tax"> Property Tax <br>
<input type="checkbox" name="taxes[]" value="Water Tax"> Water Tax <br>
<input type="checkbox" name="taxes[]" value="Electric Tax"> Electric Tax <br>
<input type="checkbox" name="taxes[]" value="Cleaning Tax"> Cleaning Tax <br>
<input type="checkbox" name="taxes[]" value="Street Light Maintenance Tax"> Street Light Maintenance Tax <br>


</div>

<!-- AMOUNT -->
<div class="mb-3">
<label>Amount</label>
<input type="number" name="amount" class="form-control" required>
</div>

<!-- DATE -->
<div class="mb-3">
<label>Due Date</label>
<input type="date" name="date" class="form-control" required>
</div>

<div class="text-center">
<button class="btn btn-success" name="submit">Submit</button>
</div>

</form>

</div>

</div>
</div>
</div>

</body>
</html>