<?php
$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){ die("Connection Failed: ".mysqli_connect_error()); }

// Fetch all ACTIVE members
$members = mysqli_query($conn,"SELECT * FROM committee_members WHERE status='Active' ORDER BY FIELD(designation,'Municipal Commissioner','Mayor','Deputy Mayor','Standing Committee Chairperson')");
?>

<html>
<head>
<title>Committee Members - Citizen Panel</title>
<?php include("csslink.php"); ?>

<style>
body{
    font-family: Arial, sans-serif;
    background:#ffffff; /* plain white background */
    margin:0;
    padding:0;
    color:#333;
}

/* Page Title */
h2{
    text-align:center;
    margin:30px 0;
    font-size:26px;
    font-weight:600;
}

/* Cards Container */
.cards-container{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:20px;
    padding:20px;
}

/* Individual Card */
.card{
    background:#f9f9f9; /* subtle light gray for cards */
    border-radius:10px;
    width:300px;
    padding:20px;
    box-shadow:0 3px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover{
    transform: translateY(-5px);
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.card h3{
    margin:0 0 10px 0;
    color:#222;
    font-size:20px;
    font-weight:600;
}

.card p{
    margin:5px 0;
    font-size:14px;
    color:#555;
}

.card span{
    font-weight:600;
    color:#333;
}

/* Optional small badge for designation (very subtle) */
.badge{
    display:inline-block;
    padding:4px 10px;
    border-radius:5px;
    background:#e0e0e0; /* light gray badge */
    color:#333;
    font-size:12px;
    margin-bottom:8px;
}
</style>

</head>
<body>

<?php include("header.php"); ?>

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
  <div class="container position-relative">
    <h1>Committee Members</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="mainhome.php">Home</a></li>
        <li class="current">Committee Members</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->

<h2>Navsari Municipal Corporation - Committee Members</h2>

<div class="cards-container">
<?php while($row = mysqli_fetch_assoc($members)){ ?>
    <div class="card">
        <div class="badge"><?php echo $row['designation']; ?></div>
        <h3><?php echo $row['name']; ?></h3>
        <p><span>Department:</span> <?php echo $row['department']; ?></p>
        <p><span>Role:</span> <?php echo $row['role_description']; ?></p>
    </div>
<?php } ?>
</div>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>

</body>
</html>