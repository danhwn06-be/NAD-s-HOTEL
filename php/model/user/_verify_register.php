<?php
session_start();
require_once '../connect.php';

if (isset($_POST['verify_register']) && isset($_SESSION['temp_register'])) {
    $input_code = trim($_POST['code']);
    $session_code = $_SESSION['temp_register']['code'];
    $expire_time = $_SESSION['temp_register']['expire_time'];

    // 0. Khởi tạo biến đếm số lần sai nếu chưa có
    if (!isset($_SESSION['temp_register']['attempts'])) {
        $_SESSION['temp_register']['attempts'] = 0;
    }

    // 1. Kiểm tra hết hạn
    if (time() > $expire_time) {
        unset($_SESSION['temp_register']);
        header("Location: register.php?error=" . urlencode("Mã xác thực đã hết hạn. Vui lòng đăng ký lại."));
        exit();
    }

    // 2. Kiểm tra mã (So sánh tuyệt đối === để tránh lỗi type juggling)
    if ($input_code === (string)$session_code) {
        // --- MÃ ĐÚNG: TIẾN HÀNH INSERT VÀO DB ---
        $data = $_SESSION['temp_register'];
        
        $sql = "INSERT INTO users (username, password, fullname, email, phone, role) VALUES (?, ?, ?, ?, ?, 0)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $data['username'], $data['password'], $data['fullname'], $data['email'], $data['phone']);
        
        if (mysqli_stmt_execute($stmt)) {
            unset($_SESSION['temp_register']); // Xóa session tạm
            echo "<script>alert('Đăng ký thành công! Bạn có thể đăng nhập ngay bây giờ.'); window.location.href='login.php';</script>";
            exit();
        } else {
            header("Location: verify_register.php?error=" . urlencode("Lỗi hệ thống khi tạo tài khoản. Vui lòng thử lại."));
            exit();
        }
    } else {
        // --- MÃ SAI ---
        $_SESSION['temp_register']['attempts']++;

        // Nếu sai quá 5 lần thì hủy bỏ phiên đăng ký này
        if ($_SESSION['temp_register']['attempts'] >= 5) {
            unset($_SESSION['temp_register']);
            header("Location: register.php?error=" . urlencode("Bạn đã nhập sai quá 5 lần. Vui lòng đăng ký lại."));
            exit();
        }

        header("Location: verify_register.php?error=" . urlencode("Mã xác thực không chính xác! (Còn lại " . (5 - $_SESSION['temp_register']['attempts']) . " lần thử)"));
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}
?>