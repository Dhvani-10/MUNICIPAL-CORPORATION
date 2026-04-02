<?php
session_start();

// सिर्फ committee session हटाओ
unset($_SESSION['user_id']);
unset($_SESSION['username']);
unset($_SESSION['role']);

// session destroy
session_destroy();

// home page पर redirect
header("Location: ../mainpanel/mainhome.php");
exit();
?>