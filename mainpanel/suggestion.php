<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $query = "INSERT INTO suggestions(name,email,message) VALUES('$name','$email','$message')";
    mysqli_query($conn,$query);

    echo "<script>alert('Suggestion Submitted Successfully');</script>";
}
?>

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
    <h1>Suggestion</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="mainhome.php">Home</a></li>
        <li class="current">Suggestion</li>
      </ol>
    </nav>
  </div>
</div>

<!-- Suggestion Form Section -->
<section class="section">
  <div class="container">

    <div class="section-title" style="text-align:center;">
      <h2>Give Your Suggestion</h2>
      <p>Share your valuable feedback with Navsari Municipal Corporation</p>
    </div>

    <div style="max-width:600px; margin:auto;">

      <form method="post">

        <div style="margin-bottom:15px;">
          <label>Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>

        <div style="margin-bottom:15px;">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div style="margin-bottom:15px;">
          <label>Suggestion</label>
          <textarea name="message" class="form-control" rows="5" required></textarea>
        </div>

        <div style="text-align:center;">
          <input type="submit" name="submit" value="Submit" 
          style="background:#007bff; color:white; padding:10px 25px; border:none; border-radius:5px;">
        </div>

      </form>

    </div>

  </div>
</section>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>

</main>
</body>
</html>