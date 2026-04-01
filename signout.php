<?php
ob_start();
include 'login.php';
ob_end_clean();


session_unset();
session_destroy();
header("Location:login.php");
exit;
?>