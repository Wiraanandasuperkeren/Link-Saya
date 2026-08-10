<?php
session_start();
header("Location: ".(isset($_SESSION["admin_id"]) ? "dashboard.php" : "login.php"));
exit;
?>
