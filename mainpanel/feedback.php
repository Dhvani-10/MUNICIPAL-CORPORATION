<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$error = "";
$success = "";

// Form Submit
if(isset($_POST['submit'])){
    $name = trim($_POST['name']);
    $email = $_POST['email'];
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if(empty($name) || empty($email) || empty($subject) || empty($message)){
        $error = "All fields are required!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email format!";
    } else {
        $query = "INSERT INTO feedback (name,email,subject,message)
                  VALUES ('$name','$email','$subject','$message')";
        if(mysqli_query($conn,$query)){
            $success = "Thank you! Your feedback has been submitted.";
        } else {
            $error = "Database Error!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <?php include("csslink.php"); ?>
  <title>Feedback - Navsari Municipal Corporation</title>
</head>

<body class="index-page">

<?php include("header.php"); ?>

<main class="main">

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
  <div class="container position-relative">
    <h1>Feedback</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="mainhome.php">Home</a></li>
        <li class="current">Feedback</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">

        <div class="card shadow p-4">

          <?php if($success!=""){ ?>
            <script>alert("<?php echo $success; ?>");</script>
          <?php } ?>

          <?php if($error!=""){ ?>
            <script>alert("<?php echo $error; ?>");</script>
          <?php } ?>

          <form method="post">

            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Subject</label>
              <input type="text" name="subject" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Message</label>
              <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>

            <div class="text-center">
              <button type="submit" name="submit" class="btn btn-primary px-4">
                Submit Feedback
              </button>
              <button type="reset" class="btn btn-secondary px-4">
                Clear
              </button>
            </div>

          </form>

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