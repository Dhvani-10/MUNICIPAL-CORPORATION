<?php
session_start();
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$error = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if(empty($username) || empty($password) || empty($role)){
        $error = "All fields are required!";
    }
    else{

        // ✅ ADMIN LOGIN (STATIC)
        if($role == "admin"){
            if($username == "admin" && $password == "admin123"){
                $_SESSION['admin'] = $username;

                echo "<script>
                        alert('Admin Login Successful!');
                        window.location='../adminpanel/dashboard.php';
                      </script>";
                exit();
            } else {
                $error = "Invalid Admin Credentials!";
            }
        }

        // ✅ COMMITTEE LOGIN (STATIC)
        else if($role == "committee"){
            if($username == "committee" && $password == "committee123"){
                $_SESSION['committee'] = $username;

                echo "<script>
                        alert('Committee Login Successful!');
                        window.location='../committee/c_dashboard.php';
                      </script>";
                exit();
            } else {
                $error = "Invalid Committee Credentials!";
            }
        }

        // ✅ USER LOGIN (DATABASE)
        else if($role == "user"){

            $stmt = $conn->prepare("SELECT * FROM register WHERE username=?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows == 1){

                $row = $result->fetch_assoc();

                if($row['status'] == 'blocked'){
                    $error = "Your account has been blocked by Admin. Please contact Municipal Office.";
                }
                else{

                    if(password_verify($password, $row['password'])){

                        $_SESSION['username'] = $row['username'];
                        $_SESSION['user_id'] = $row['id']; // 🔥 IMPORTANT

                        echo "<script>
                                alert('Login Successful!');
                                window.location='services.php';
                              </script>";
                        exit();

                    } else {
                        $error = "Invalid Password!";
                    }
                }

            } else {
                $error = "Invalid Username!";
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include("csslink.php"); ?>
  <title>Login - Navsari Municipal Corporation</title>


</head>

<body class="index-page">

<?php include("header.php"); ?>

<main class="main">

<div class="page-title dark-background" style="background-image: url(assets/img/h1.jpeg);">
  <div class="container position-relative">
    <h1>Login</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="mainhome.php">Home</a></li>
        <li class="current">Login</li>
      </ol>
    </nav>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">

        <div class="card shadow p-4">

          <?php if($error!=""){ ?>
            <script>alert("<?php echo $error; ?>");</script>
          <?php } ?>

          <form method="post">

            <!-- ✅ ROLE DROPDOWN (ADDED) -->
            <div class="mb-3">
              <label class="form-label">Login As</label>
              <select name="role" class="form-control" required>
                <option value="">-- Select Role --</option>
                <option value="admin">Admin</option>
                <option value="committee">Committee</option>
                <option value="user">User</option>
              </select>
            </div>

            <!-- Username -->
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>

            <!-- Forgot Password -->
            <div class="mb-3 text-end">
              <a href="email/forgot_password.php" class="text-danger">
                Forgot Password?
              </a>
            </div>

            <div class="text-center">
              <button type="submit" name="login" class="btn btn-primary px-4">
                Login
              </button>
              <button type="reset" class="btn btn-secondary px-4">
                Clear
              </button>
            </div>

            <div class="text-center mt-3">
              <p>
                Don't have an account? 
                <a href="register.php" class="text-primary fw-bold">
                  Register Here
                </a>
              </p>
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