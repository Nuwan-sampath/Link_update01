<?php
session_start();
$_SESSION = array(); // Clear array data
session_destroy();   // Destroy structural server tracking
header("Location: login.html");
exit();
?>