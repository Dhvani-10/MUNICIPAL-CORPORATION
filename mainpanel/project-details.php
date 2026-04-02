<?php
$conn = mysqli_connect("localhost","root","","nmc");

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM projects WHERE id='$id'"));
?>

<html>
<head>
    <?php include("csslink.php"); ?> 
</head>    

<body>

<?php include("header.php"); ?> 

<main class="main">

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
  <div class="container position-relative">
    <h1><?php echo $data['title']; ?></h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="projects.php">Projects</a></li>
        <li class="current">Project Details</li>
      </ol>
    </nav>
  </div>
</div>
<!-- End Page Title -->


<!-- Project Details Section -->
<section id="project-details" class="project-details section">

  <div class="container" data-aos="fade-up">

    <div class="portfolio-details-slider swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": {
            "delay": 5000
          },
          "slidesPerView": "auto",
          "navigation": {
            "nextEl": ".swiper-button-next",
            "prevEl": ".swiper-button-prev"
          },
          "pagination": {
            "el": ".swiper-pagination",
            "type": "bullets",
            "clickable": true
          }
        }
      </script>

      <div class="swiper-wrapper align-items-center">

        <?php if(!empty($data['image1'])){ ?>
        <div class="swiper-slide">
          <img src="assets/img/projects/<?php echo $data['image1']; ?>" alt="">
        </div>
        <?php } ?>

        <?php if(!empty($data['image2'])){ ?>
        <div class="swiper-slide">
          <img src="assets/img/projects/<?php echo $data['image2']; ?>" alt="">
        </div>
        <?php } ?>

        <?php if(!empty($data['image3'])){ ?>
        <div class="swiper-slide">
          <img src="assets/img/projects/<?php echo $data['image3']; ?>" alt="">
        </div>
        <?php } ?>

      </div>

      <div class="swiper-button-prev"></div>
      <div class="swiper-button-next"></div>
      <div class="swiper-pagination"></div>
    </div>


    <div class="row justify-content-between gy-4 mt-4">

      <!-- Left Side Description -->
      <div class="col-lg-8" data-aos="fade-up">
        <div class="portfolio-description">
          <h2><?php echo $data['title']; ?></h2>

          <p>
            <?php echo $data['full_desc']; ?>
          </p>

        </div>
      </div>


      <!-- Right Side Info -->
      <div class="col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="portfolio-info">
          <h3>Project information</h3>
          <ul>
            <li><strong>Category</strong> <?php echo $data['category']; ?></li>
            <li><strong>Project ID</strong> <?php echo $data['id']; ?></li>
            <li><strong>Status</strong> Active</li>
            <li><a href="projects.php" class="btn-visit align-self-start">Back to Projects</a></li>
          </ul>
        </div>
      </div>

    </div>

  </div>

</section>

</main>

<?php include("footer.php"); ?> 
<?php include("jslink.php"); ?> 

</body>
</html>