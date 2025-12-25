<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('../model/connect.php');

if (!isset($_SESSION['admin_username'])) { header("Location: login.php"); exit(); }

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM room_types WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Đã xóa loại phòng.'];
    }
}
header("Location: room_types.php");
?>