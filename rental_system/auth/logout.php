<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/rental_system/config/db.php';
session_destroy();
header("Location: /rental_system/auth/login.php");
exit();
?>