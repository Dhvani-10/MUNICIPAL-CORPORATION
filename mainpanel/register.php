<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$error = "";

if(isset($_POST['submit'])){

    $regdate  = $_POST['regdate'];
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $contact  = $_POST['contact'];
    $email    = $_POST['email'];
    $address  = trim($_POST['address']);
    $aadhaar  = $_POST['aadhaar'];

    $today = date("Y-m-d");

    if(empty($regdate) || empty($fullname) || empty($username) || empty($password) || empty($contact) || empty($email) || empty($address) || empty($aadhaar)){
        $error = "All fields are required!";
    }
    elseif($regdate != $today){
        $error = "Register date must be today's date only!";
    }
    elseif(!preg_match("/^[a-zA-Z ]+$/",$fullname)){
        $error = "Full Name must contain letters only!";
    }
    elseif(!preg_match("/^[a-zA-Z ]+$/",$username)){
        $error = "Username must contain letters only!";
    }
    elseif(strlen($password) < 6){
        $error = "Password must be minimum 6 characters!";
    }
    elseif(!preg_match("/^[0-9]{10}$/",$contact)){
        $error = "Contact number must be exactly 10 digits!";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email format!";
    }
    
    elseif(!preg_match("/^[0-9]{4}-[0-9]{4}-[0-9]{4}$/",$aadhaar)){
        $error = "Aadhaar format must be 1234-5678-9012!";
    }
    else{

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO register 
                  (regdate, fullname, username, password , contact, email, address, aadhaar)
                  VALUES 
                  ('$regdate','$fullname','$username','$hashed_password','$contact','$email','$address','$aadhaar')";

        if(mysqli_query($conn,$query)){
            echo "<script>
                    alert('Registration Successful!');
                    window.location='login.php';
                  </script>";
        } 
        else{
            $error = "Database Error!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<?php include("csslink.php"); ?>
<title>Register - Navsari Municipal Corporation</title>
</head>

<body class="index-page">

<?php include("header.php"); ?>

<main class="main">

<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
<div class="container position-relative">
<h1>Register</h1>
<nav class="breadcrumbs">
<ol>
<li><a href="mainhome.php">Home</a></li>
<li class="current">Register</li>
</ol>
</nav>
</div>
</div>

<section class="section">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card shadow p-4">

<?php if($error != ""){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="post">

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Register ID</label>
<input type="text" class="form-control" value="Auto Generated" readonly>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Register Date</label>
<input type="date" name="regdate" class="form-control"
value="<?php echo date('Y-m-d'); ?>"
min="<?php echo date('Y-m-d'); ?>"
max="<?php echo date('Y-m-d'); ?>" required>
</div>

<div class="form-group">
<label>Full Name</label>
<input type="text" name="fullname" class="form-control"
pattern="[A-Za-z ]+" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control"
pattern="[A-Za-z ]+" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control"
minlength="6" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Contact No</label>
<input type="text" name="contact" class="form-control"
pattern="[0-9]{10}" maxlength="10" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Aadhaar Number</label>
<input type="text" name="aadhaar" id="aadhaar" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Address</label>
<textarea name="address" class="form-control" rows="2" required></textarea>
</div>

</div>

<div class="text-center mt-3">
<button type="submit" name="submit" class="btn btn-primary px-4">Submit</button>
<button type="reset" class="btn btn-secondary px-4">Clear</button>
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

<script>
document.getElementById("aadhaar").addEventListener("input", function(e){

    let value = e.target.value;

    // Remove non-digits
    value = value.replace(/\D/g, '');

    // Limit 12 digits
    value = value.substring(0,12);

    // Add hyphen after 4 digits
    value = value.replace(/(\d{4})(?=\d)/g, "$1-");

    e.target.value = value;
});
</script>

</body>
</html>