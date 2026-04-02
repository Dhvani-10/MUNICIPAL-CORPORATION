<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

if(isset($_GET['slug'])){
    $slug = $_GET['slug'];

    $query = "SELECT * FROM departments WHERE dept_slug='$slug' AND status='Active'";
    $result = mysqli_query($conn,$query);
    $row = mysqli_fetch_assoc($result);

    if(!$row){
        echo "Department Not Found";
        exit();
    }
}else{
    echo "Invalid Access";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $row['dept_name']; ?></title>
    <?php include("csslink.php"); ?>
</head>
<body>

<?php include("header.php"); ?>

<main class="main">

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/page-title-bg.jpg);">
  <div class="container position-relative">
    <h1><?php echo $row['dept_name']; ?></h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="department.php">Department</a></li>
        <li class="current"><?php echo $row['dept_name']; ?></li>
      </ol>
    </nav>
  </div>
</div>

<div class="container">
<div class="row">

<!-- LEFT SIDE CONTENT -->
<div class="col-lg-8">

<section id="blog-details" class="blog-details section">
<div class="container">

<article class="article">

<div class="post-img">
  <img src="../adminpanel/uploads/<?php echo $row['dept_image']; ?>" alt="" class="img-fluid">
</div>

<h2 class="title"><?php echo $row['dept_name']; ?></h2>

<div class="meta-top">
  <ul>
    <li class="d-flex align-items-center">
      <i class="bi bi-person"></i> 
      <?php echo $row['head_officer']; ?>
    </li>

    <li class="d-flex align-items-center">
      <i class="bi bi-clock"></i> 
      <?php echo $row['working_hours']; ?>
    </li>

    <li class="d-flex align-items-center">
      <i class="bi bi-telephone"></i> 
      <?php echo $row['contact_number']; ?>
    </li>
  </ul>
</div>

<div class="content">

<p><?php echo nl2br($row['full_description']); ?></p>

<h3>Services</h3>
<p><?php echo nl2br($row['services']); ?></p>

<h3>Complaint Types Handled</h3>
<p><?php echo nl2br($row['complaint_types']); ?></p>

<h3>Office Address</h3>
<p><?php echo nl2br($row['office_address']); ?></p>

<h3>Email</h3>
<p><?php echo $row['email']; ?></p>

</div>

<div class="meta-bottom">
<i class="bi bi-folder"></i>
<ul class="cats">
<li><a href="#">Department</a></li>
</ul>
</div>

</article>

</div>
</section>

</div>

<!-- RIGHT SIDEBAR -->
<div class="col-lg-4 sidebar">

<div class="widgets-container">

<!-- Search Widget -->
<div class="search-widget widget-item">
  <h3 class="widget-title">Search</h3>
  <form action="">
    <input type="text">
    <button type="submit"><i class="bi bi-search"></i></button>
  </form>
</div>

<!-- Categories Widget -->
<div class="categories-widget widget-item">
  <h3 class="widget-title">Departments</h3>
  <ul class="mt-3">
  <?php
    $cat_query = "SELECT dept_name, dept_slug FROM departments WHERE status='Active'";
    $cat_result = mysqli_query($conn,$cat_query);
    while($cat = mysqli_fetch_assoc($cat_result)){
  ?>
    <li>
      <a href="department-details.php?slug=<?php echo $cat['dept_slug']; ?>">
        <?php echo $cat['dept_name']; ?>
      </a>
    </li>
  <?php } ?>
  </ul>
</div>

</div>
</div>

</div>
</div>

</main>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>

</body>
</html>