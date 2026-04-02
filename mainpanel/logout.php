<?php
session_start();   // Session start करना जरूरी है

// सभी session variables को खाली कर दो
session_unset();

// session destroy कर दो
session_destroy();

// User को redirect कर दो login page पर
header("Location: login.php");
exit();
?>