<?php
$conn = mysqli_connect("localhost","root","","nmc");

// TOTAL
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM taxes"));

// PAID
$paid = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as paid FROM taxes WHERE status='paid'"));

// UNPAID
$unpaid = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as unpaid FROM taxes WHERE status='unpaid'"));

// TOTAL AMOUNT
$amount = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(amount) as total_amount FROM taxes WHERE status='paid'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* RESET */
body{
    margin:0;
    padding:0;
    background:#f4f6f9;
}

/* 🔥 PERFECT CENTER FIX */
.main-content{
    margin-left:150px; /* sidebar */
    width:calc(100% - 220px);
    display:flex;
    justify-content:center;
}

/* INNER BOX */
.content-wrapper{
    width:100%;
    max-width:1000px;
    padding:40px 20px;
}

/* TITLE */
h2{
    text-align:center;
    font-weight:600;
    margin-bottom:40px;
}

/* CARD */
.card{
    border:none;
    border-radius:12px;
    background:#fff;
    box-shadow:0 2px 10px rgba(0,0,0,0.06);
    transition:0.3s;
}

/* HOVER */
.card-hover:hover{
    transform:translateY(-4px);
}

/* COLORS */
.card-total{border-left:5px solid #5c7cfa;}
.card-paid{border-left:5px solid #40c057;}
.card-unpaid{border-left:5px solid #fa5252;}
.card-amount{border-left:5px solid #fab005;}

.card-manage{border-left:5px solid #339af0;}
.card-details{border-left:5px solid #868e96;}

/* TEXT */
.card h4{
    margin-bottom:10px;
    color:#555;
}

.card h2{
    font-size:26px;
    font-weight:bold;
}

/* REMOVE UNDERLINE */
a, a:hover{
    text-decoration:none !important;
    color:inherit;
}

/* ICON SPACING */
.card p{
    margin-top:10px;
}

</style>

</head>

<body>

<?php include("../header.php"); ?>
<?php include("../sidebar.php"); ?>

<div class="main-content">
<div class="content-wrapper">

<h2>Payment Dashboard</h2><br></br>

<div class="row text-center justify-content-center">

<div class="col-md-3 mb-4">
<div class="card p-3 card-total">
<h4>Total Taxes</h4>
<h2><?php echo $total['total']; ?></h2>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card p-3 card-paid">
<h4>Paid</h4>
<h2><?php echo $paid['paid']; ?></h2>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card p-3 card-unpaid">
<h4>Unpaid</h4>
<h2><?php echo $unpaid['unpaid']; ?></h2>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card p-3 card-amount">
<h4>Total Amount</h4>
<h2>₹ <?php echo $amount['total_amount']; ?></h2>
</div>
</div>

</div>

<hr class="my-5">

<div class="row text-center justify-content-center">

<div class="col-md-4 mb-4">
<a href="manage_pay.php">
<div class="card p-4 card-manage card-hover">
<h4>Manage Tax</h4>
<p>➕ Add / Manage Tax</p>
</div>
</a>
</div>

<div class="col-md-4 mb-4">
<a href="payment_detail.php">
<div class="card p-4 card-details card-hover">
<h4>Payment Details</h4>
<p>📄 View All Payments</p>
</div>
</a>
</div>

</div>

</div>
</div>

</body>
</html>