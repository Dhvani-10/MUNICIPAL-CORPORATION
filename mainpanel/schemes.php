<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$result = mysqli_query($conn,"SELECT * FROM schemes ORDER BY id DESC");
?>

<html>
<head>
    <?php include("csslink.php"); ?> 
    <link rel="stylesheet" href="event.css">
</head>    

<body>
<?php include("header.php"); ?> 

<main class="main">


<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
  <div class="container position-relative">
    <h1>Schemes</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="mainhome.php">Home</a></li>
        <li class="current">Schemes</li>
      </ol>
    </nav>
  </div>
</div>


<section class="section">
  <div class="container">

    <div class="section-title" style="text-align:center;">
      <h2>Government Schemes</h2>
      <p>Explore various schemes provided by Navsari Municipal Corporation</p>
    </div>

    <div class="row gy-4">

<?php
if(mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_assoc($result)){
?>

<div class="col-lg-4 col-md-6">
  <div class="post-item position-relative h-100 d-flex flex-column" 
       style="border:1px solid #ddd; padding:20px; border-radius:10px; background:white;">

      
      <h3 class="post-title">
        <?php echo $row['title']; ?>
      </h3>

      
      <p style="margin-top:10px;">
        <?php echo $row['description']; ?>
      </p>

     
      <a href="<?php echo $row['link']; ?>" target="_blank" 
         style="margin-top:auto; background:#007bff; color:white; padding:8px 15px; border-radius:5px; text-decoration:none; text-align:center;">
         View Scheme
      </a>

  </div>
</div>

<?php 
}
} else {
echo "<p style='text-align:center; margin-top:20px;'>No Schemes Available</p>";
}
?>

    </div>

  </div>
</section>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>

</main>
</body>
</html>