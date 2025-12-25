<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Kết nối database từ thư mục admin (lùi ra 1 cấp để vào php/model)
require_once('../model/connect.php');

// Kiểm tra quyền Admin
if (!isset($_SESSION['admin_username']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NAD's HOTEL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../../css/admin.css">
</head>
<body class="admin-body">
    <div class="sidebar">
        <div class="sidebar__header">
            <h2 class="sidebar__title">NAD's ADMIN</h2>
        </div>
        <a href="index.php" class="sidebar__link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"><i class="fa fa-dashboard"></i> Tổng quan</a>
        <a href="room_types.php" class="sidebar__link <?php echo basename($_SERVER['PHP_SELF']) == 'room_types.php' ? 'active' : ''; ?>"><i class="fa fa-bed"></i> Loại Phòng</a>
        <a href="bookings.php" class="sidebar__link <?php echo basename($_SERVER['PHP_SELF']) == 'bookings.php' ? 'active' : ''; ?>"><i class="fa fa-calendar-check-o"></i> Đặt Phòng</a>
        <a href="users.php" class="sidebar__link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>"><i class="fa fa-users"></i> Khách Hàng</a>
        <a href="promotions.php" class="sidebar__link <?php echo basename($_SERVER['PHP_SELF']) == 'promotions.php' ? 'active' : ''; ?>"><i class="fa fa-tags"></i> Khuyến Mãi</a>
        <a href="slides.php" class="sidebar__link <?php echo basename($_SERVER['PHP_SELF']) == 'slides.php' ? 'active' : ''; ?>"><i class="fa fa-picture-o"></i> Slideshow</a>
        <a href="banners.php" class="sidebar__link <?php echo basename($_SERVER['PHP_SELF']) == 'banners.php' ? 'active' : ''; ?>"><i class="fa fa-image"></i> Banner</a>
        <a href="contacts.php" class="sidebar__link <?php echo basename($_SERVER['PHP_SELF']) == 'contacts.php' ? 'active' : ''; ?>"><i class="fa fa-envelope"></i> Liên Hệ</a>
        
        <!-- Bạn có thể thêm menu Quản lý Phòng, User ở đây -->
        <a href="../model/index.php" target="_blank" class="sidebar__link"><i class="fa fa-home"></i> Xem Trang chủ</a>
        <a href="logout.php" class="sidebar__link"><i class="fa fa-sign-out"></i> Đăng xuất</a>
    </div>
    <div class="main-content">