<?php
$conn = mysqli_connect("localhost","root","","nmc");
?>

<html>
    <head>
        <?php include("csslink.php"); ?> 
    </head>    
    <body>
        <?php include("header.php"); ?> 
        <main class="main">
             <div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
      <div class="container position-relative">
        <h1>Projects</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="mainhome.php">Home</a></li>
            <li class="current">Projects</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Projects Section -->
    <section id="projects" class="projects section">

      <div class="container">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">All</li>
            <li data-filter=".filter-remodeling">Remodeling</li>
            <li data-filter=".filter-construction">Construction</li>
            <li data-filter=".filter-repairs">Repairs</li>
            <li data-filter=".filter-design">Design</li>
          </ul><!-- End Portfolio Filters -->

     <div class="row gy-4 isotope-container">
      <?php
$result = mysqli_query($conn,"SELECT * FROM projects ORDER BY id DESC");
while($row = mysqli_fetch_assoc($result)){
?>
<div class="col-lg-4 col-md-6 portfolio-item isotope-item <?php echo $row['category']; ?>">
  <div class="portfolio-content h-100">

    <img src="assets/img/projects/<?php echo $row['image1']; ?>" class="img-fluid" alt="">

    <div class="portfolio-info">
      <h4><?php echo $row['title']; ?></h4>
      <p><?php echo substr($row['short_desc'],0,60); ?></p>

      <a href="assets/img/projects/<?php echo $row['image1']; ?>" 
         title="<?php echo $row['title']; ?>" 
         data-gallery="portfolio-gallery-app" 
         class="glightbox preview-link">
         <i class="bi bi-zoom-in"></i>
      </a>

      <a href="project-details.php?id=<?php echo $row['id']; ?>" 
         title="More Details" 
         class="details-link">
         <i class="bi bi-link-45deg"></i>
      </a>

    </div>

  </div>
</div>
<?php } ?>


      </div>

    </section><!-- /Projects Section -->
        </main>
        <?php include("footer.php"); ?> 
        <?php include("jslink.php"); ?> 
    </body>
</html>   