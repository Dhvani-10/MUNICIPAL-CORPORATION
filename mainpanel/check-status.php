<?php
$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$results = [];

if(isset($_POST['check'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);

    $query = "SELECT e.title, e.event_date, p.status
              FROM event_participants p
              JOIN events e ON p.event_id = e.id
              WHERE p.email='$email'
              ORDER BY p.created_at DESC";

    $run = mysqli_query($conn,$query);

    if(mysqli_num_rows($run) > 0){
        while($row = mysqli_fetch_assoc($run)){
            $results[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<?php include("csslink.php"); ?>
<style>
.status-card{
    max-width:600px;
    margin:auto;
    padding:30px;
    background:#fff;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    border-radius:8px;
}

.status-card input{
    width:100%;
    padding:8px;
    margin-top:6px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:4px;
}

.status-card button{
    background:#f1f1f1;
    border:none;
    padding:8px 16px;
    border-radius:4px;
    cursor:pointer;
}

.status-box{
    background:#f9f9f9;
    padding:12px;
    margin-top:15px;
    border-radius:6px;
}

.approved{ color:green; font-weight:600; }
.rejected{ color:red; font-weight:600; }
.pending{ color:#999; font-weight:600; }

.no-record{
    margin-top:15px;
    color:#555;
}
</style>
</head>

<body>
<?php include("header.php"); ?>

<main class="main">

<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
  <div class="container position-relative">
    <h1>Check Registration Status</h1>
  </div>
</div>

<section class="section">
<div class="container">

<div class="status-card">

<form method="POST">
<label>Email Address</label>
<input type="email" name="email" required>
<button type="submit" name="check">Check Status</button>
</form>

<?php if(isset($_POST['check'])){ ?>

    <?php if(count($results) > 0){ ?>

        <?php foreach($results as $row){ ?>
            <div class="status-box">
                <h4><?php echo $row['title']; ?></h4>
                <p><?php echo date("d M Y", strtotime($row['event_date'])); ?></p>

                <?php if($row['status'] == "Approved"){ ?>
                    <p class="approved">Approved ✔</p>
                <?php } elseif($row['status'] == "Rejected"){ ?>
                    <p class="rejected">Rejected ✖</p>
                <?php } else { ?>
                    <p class="pending">Pending ⏳</p>
                <?php } ?>
            </div>
        <?php } ?>

    <?php } else { ?>
        <p class="no-record">No registration found for this email.</p>
    <?php } ?>

<?php } ?>

</div>

</div>
</section>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>
</main>

</body>
</html>