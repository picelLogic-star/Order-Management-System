<?php
require_once 'functions.php';
header("Location: " . (isset($_SESSION['user_id']) ? "dashboard.php" : "login.php"));
exit;
?>