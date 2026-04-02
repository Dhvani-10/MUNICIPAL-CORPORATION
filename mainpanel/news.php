<html>
<head>
    <?php include("csslink.php"); ?> 
    <link rel="stylesheet" href="news-frontend.css">
</head>    
<body>
    <?php include("header.php"); ?> 

    <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
      <div class="container position-relative">
        <h1>News</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="mainhome.php">Home</a></li>
            <li class="current">News</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

<section id="news" class="recent-blog-posts section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Latest News</h2>
    <p>Stay updated with Navsari Municipal Corporation announcements</p>
  </div>

  <div class="container">
    <div class="row gy-4">

      <?php
      $conn = mysqli_connect("localhost", "root", "", "nmc");

      if(!$conn){
          die("Connection Failed: " . mysqli_connect_error());
      }

      $query = "SELECT * FROM news 
                WHERE status='Published' AND newsfor='Public'
                ORDER BY newsdate DESC";

      $result = mysqli_query($conn, $query);

      if(mysqli_num_rows($result) > 0)
      {
          while($row = mysqli_fetch_assoc($result)) {
      ?>

      <div class="col-lg-4 col-md-6">
        <div class="post-item position-relative h-100">

          <div class="post-content d-flex flex-column">
            <span class="post-date">
              <?php echo date("d M Y", strtotime($row['newsdate'])); ?>
            </span>

            <h3 class="post-title mt-2">
              <?php echo $row['heading']; ?>
            </h3>

            <!-- Scrollable Details Box -->
            <p style="max-height:150px; overflow-y:auto;">
              <?php echo nl2br($row['details']); ?>
            </p>

          </div>

        </div>
      </div>

      <?php 
          }
      } 
      else 
      {
          echo "<p style='text-align:center; margin-top:20px;'>No News Available</p>";
      }

      mysqli_close($conn);
      ?>

    </div>
  </div>

</section>

    <?php include("footer.php"); ?>
    <?php include("jslink.php"); ?>
</main>
</body>
</html>