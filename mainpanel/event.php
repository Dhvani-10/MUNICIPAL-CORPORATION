<html>
<head>
    <?php include("csslink.php"); ?> 
    <link rel="stylesheet" href="event.css">
</head>    
<body>
<?php include("header.php"); ?> 

<main class="main">

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
  <div class="container position-relative">
    <h1>Events</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="mainhome.php">Home</a></li>
        <li class="current">Events</li>
      </ol>
    </nav>
  </div>
</div>

<section id="events" class="recent-blog-posts section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Upcoming Events</h2>
    <p>Participate in Navsari Municipal Corporation activities</p>
  </div>

  <div class="container">
    <div class="row gy-4">

<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$today = date("Y-m-d");

$result = mysqli_query($conn,"
SELECT * FROM events 
ORDER BY 
CASE 
    WHEN event_date >= '$today' THEN 0 
    ELSE 1 
END,
event_date ASC
");

if(mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_assoc($result)){

$today = date("Y-m-d"); // current date
$eventDate = $row['event_date'];
?>

<div class="col-lg-4 col-md-6">
  <div class="post-item position-relative h-100 d-flex flex-column">

      <!-- Title -->
      <h3 class="post-title">
        <?php echo $row['title']; ?>
      </h3>

      <!-- Date -->
      <div class="event-date">
        <i class="bi bi-calendar-event"></i>
        <?php echo date("d M Y", strtotime($row['event_date'])); ?>
      </div>

      <!-- Location -->
      <div class="event-location">
        <i class="bi bi-geo-alt"></i>
        <?php echo $row['location']; ?>
      </div>

      <!-- Register Button Logic -->
      <?php if($eventDate >= $today){ ?>
          <a href="event-register.php?event_id=<?php echo $row['id']; ?>" 
             class="register-btn mt-auto">
             Register Now
          </a>
      <?php } else { ?>
          <button class="register-btn mt-auto" style="background:#ccc; color:#666; cursor:not-allowed;" disabled>
               Registration Closed
          </button>
      <?php } ?>

  </div>
</div>

<?php 
}
} else {
echo "<p style='text-align:center; margin-top:20px;'>No Events Available</p>";
}

mysqli_close($conn);
?>

    </div>

    <!-- 🔥 STATUS CHECK BUTTON ADDED HERE -->
    <div style="text-align:center; margin-top:40px;">
        <a href="check-status.php" 
           style="background:#f1f1f1; padding:10px 22px; border-radius:5px; text-decoration:none; display:inline-block; transition:0.3s;">
           Check Registration Status
        </a>
    </div>

  </div>

</section>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>
</main>
</body>
</html>