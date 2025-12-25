<?php
session_start();
unset($_SESSION['admin_username']);
unset($_SESSION['admin_id']);

// Xóa session user side
unset($_SESSION['id-user']);
unset($_SESSION['username']);
unset($_SESSION['role']);

header("Location: login.php");
exit();
?>