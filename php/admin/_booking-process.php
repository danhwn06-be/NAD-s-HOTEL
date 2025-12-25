<?php
session_start();
require_once('../model/connect.php');

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Xóa chi tiết đơn trước
    mysqli_query($conn, "DELETE FROM booking_details WHERE booking_id=$id");
    
    // Xóa đơn đặt phòng
    if (mysqli_query($conn, "DELETE FROM bookings WHERE id=$id")) {
        echo "<script>alert('Đã xóa đơn đặt phòng thành công!'); window.location.href='bookings.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi xóa đơn!'); window.location.href='bookings.php';</script>";
    }
} else {
    header("Location: bookings.php");
}
?>