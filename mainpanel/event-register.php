<?php
$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

if(!isset($_GET['event_id'])){
    die("Invalid Event");
}

$event_id = intval($_GET['event_id']);
$event_query = mysqli_query($conn,"SELECT * FROM events WHERE id=$event_id");
$event = mysqli_fetch_assoc($event_query);

if(!$event){
    die("Event Not Found");
}

// 🔥 DATE CHECK
$today = date("Y-m-d");
$eventDate = $event['event_date'];

if($eventDate < $today){
    echo "<script>
            alert('Sorry, you are late! Registration is closed.');
            window.location='event.php';
          </script>";
    exit();
}

if(isset($_POST['register'])){

    // 🔥 AGAIN CHECK (security purpose)
    if($eventDate < $today){
        echo "<script>
                alert('Sorry, registration is already closed!');
                window.location='event.php';
              </script>";
        exit();
    }

    $name    = mysqli_real_escape_string($conn,$_POST['name']);
    $email   = mysqli_real_escape_string($conn,$_POST['email']);
    $contact = mysqli_real_escape_string($conn,$_POST['contact']);
    $age     = intval($_POST['age']);

    mysqli_query($conn,"INSERT INTO event_participants
    (event_id,name,email,contact,age,status)
    VALUES
    ('$event_id','$name','$email','$contact','$age','Pending')");

    echo "<script>
            alert('Registration Submitted Successfully! Please check status later.');
            window.location='event.php';
          </script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<?php include("csslink.php"); ?>
<link rel="stylesheet" href="event-register.css">
</head>

<body>
<?php include("header.php"); ?>

<main class="main">

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
  <div class="container position-relative">
    <h1>Event Registration</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="event.php">Event</a></li>
        <li class="current">Event Registration</li>
      </ol>
    </nav>
  </div>
</div>

<section id="event-register" class="section">
<div class="container">
<div class="register-card">

<h3 class="event-name"><?php echo $event['title']; ?></h3>

<p class="event-info">
<i class="bi bi-calendar-event"></i>
<?php echo date("d M Y", strtotime($event['event_date'])); ?>
</p>

<p class="event-info">
<i class="bi bi-geo-alt"></i>
<?php echo $event['location']; ?>
</p>

<form method="POST">

<div class="form-group">
<label>Full Name</label>
<input type="text" name="name"
       required
       pattern="[A-Za-z ]+"
       title="Full Name must contain only alphabets">
</div>

<div class="form-group">
<label>Email Address</label>
<input type="email" name="email"
       required
       pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
       title="Enter valid email">
</div>

<div class="form-group">
<label>Contact Number</label>
<input type="tel" name="contact"
       required
       pattern="[0-9]{10}"
       maxlength="10"
       title="Contact number must be 10 digits">
</div>

<div class="form-group">
<label>Age</label>
<input type="number" name="age"
       required
       min="<?php echo $event['min_age']; ?>"
       max="<?php echo $event['max_age']; ?>"
       title="Age must be between <?php echo $event['min_age']; ?> and <?php echo $event['max_age']; ?>">
</div>

<button type="submit" name="register" class="submit-btn">
Register Now
</button>

</form>

</div>
</div>
</section>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>
</main>

</body>
</html>