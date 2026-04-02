<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<header id="header" class="header d-flex align-items-center fixed-top">
<div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

<a href="index.html" class="logo d-flex align-items-center">
<!-- Uncomment the line below if you also wish to use an image logo -->
<!-- <img src="assets/img/logo.png" alt=""> -->
<h1 class="sitename"></h1> <span></span>
</a>

<nav id="navmenu" class="navmenu">
<ul>

<li><a href="mainhome.php" class="active">Home</a></li>

<?php
// 🔹 अगर user login नहीं है
if(!isset($_SESSION['username'])){
?>

<li><a href="register.php">Register</a></li>
<li><a href="login.php">Login</a></li>
<li><a href="services.php">Services</a></li>
<li><a href="about.php">About</a></li>
<li><a href="contact.php">Contact</a></li>

<?php
}
// 🔹 अगर user login है
else{
?>

<li><a href="services.php">Services</a></li>
<li><a href="projects.php">Projects</a></li>

<li class="dropdown"><a href="#"><span>Citizen Corner</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
<ul>
<li><a href="department.php">Department</a></li>
<li><a href="event.php">Event</a></li>
<li><a href="news.php">News</a></li>
<li><a href="schemes.php">Schemes</a></li>
<li><a href="feedback.php">Feedback</a></li>
<li><a href="notice.php">Notice</a></li>
<li><a href="tax_show.php">Show Tex</a></li>
<li><a href="suggestion.php">Suggestion</a></li>
</ul>
</li>
<li><a href="committee_member.php">Committee Members</a></li> 
<li><a href="complaint.php">Complaint</a></li>     
<li><a href="contact.php">Contact</a></li>

<!-- 👤 Profile Icon -->
<li>
<a href="profile.php">
<i class="bi bi-person-circle" style="font-size:22px;"></i>
</a>
</li>

<li><a href="logout.php">Logout</a></li>

<?php
}
?>

</ul>

<i class="mobile-nav-toggle d-xl-none bi bi-list"></i>

</nav>

</div>
</header>