<?php
$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

// Fetch all notices
$noticeResult = mysqli_query($conn, "SELECT * FROM notice ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("csslink.php"); ?>
    <title>Notice - Navsari Municipal Corporation</title>
</head>

<body class="index-page">

<?php include("header.php"); ?>

<main class="main">

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
    <div class="container position-relative">
        <h1>Notice</h1>
        <nav class="breadcrumbs">
            <ol>
                <li><a href="mainhome.php">Home</a></li>
                <li class="current">Notice</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Notices Section -->
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <?php if(mysqli_num_rows($noticeResult) > 0){ 
                    while($notice = mysqli_fetch_assoc($noticeResult)){ ?>
                        <div class="card shadow mb-4 p-3">
                            <h4 class="mb-2"><?php echo htmlspecialchars($notice['title']); ?></h4>
                            <p><?php echo nl2br(htmlspecialchars($notice['description'])); ?></p>
                            <small class="text-muted">
                                Posted on: <?php echo date("d M Y", strtotime($notice['created_at'])); ?>
                            </small>
                        </div>
                <?php } 
                } else { ?>
                    <div class="alert alert-info">No notices available at the moment.</div>
                <?php } ?>

            </div>
        </div>
    </div>
</section>

</main>

<?php include("footer.php"); ?>
<?php include("jslink.php"); ?>

</body>
</html>