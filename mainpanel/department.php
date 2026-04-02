<?php
// Database Connection
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

// Fetch Departments
$query = "SELECT * FROM departments WHERE status='Active' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Departments</title>
    <?php include("csslink.php"); ?>
</head>
<body>

<?php include("header.php"); ?>

<main class="main">

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
  <div class="container position-relative">
    <h1>Departments</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="mainhome.php">Home</a></li>
        <li class="current">Department</li>
      </ol>
    </nav>
  </div>
</div>

<!-- Department Section -->
<section class="blog-posts section">
  <div class="container">
    <div class="row gy-4">

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>

      <div class="col-lg-4">
        <article class="position-relative h-100">

          <div class="post-img position-relative overflow-hidden">
            <img src="../adminpanel/uploads/<?php echo $row['dept_image']; ?>" class="img-fluid" alt="">
          </div>

          <div class="post-content d-flex flex-column">

            <h3 class="post-title">
              <?php echo $row['dept_name']; ?>
            </h3>

            <p>
              <?php echo $row['short_description']; ?>
            </p>

            <a href="department-details.php?slug=<?php echo $row['dept_slug']; ?>" 
               class="readmore stretched-link">
               <span>Read More</span>
            </a>

          </div>

        </article>
      </div>

<?php
    }
}else{
?>

<div class="col-12 text-center">
    <h4>No Departments Available</h4>
</div>

<?php } ?>

    </div>
  </div>
</section>

</main>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>

</body>
</html>