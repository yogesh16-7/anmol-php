<?php
include "header.php";
unset($_SESSION['customer']);
$_SESSION['success_message'] = "You have logged out successfully.";
header('location: '.BASE_URL.'login.php');
exit;