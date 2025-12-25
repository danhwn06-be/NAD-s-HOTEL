<?php
session_start();

if (isset($_POST['verify']) && isset($_SESSION['temp_login'])) {
    $entered_otp = trim($_POST['otp']);
    $stored_otp = $_SESSION['temp_login']['otp'];
    $expiry = $_SESSION['temp_login']['otp_expiry'];

    // 0. Khởi tạo biến đếm số lần sai nếu chưa có
    if (!isset($_SESSION['temp_login']['attempts'])) {
        $_SESSION['temp_login']['attempts'] = 0;
    }

    // 1. Kiểm tra hết hạn
    if (time() > $expiry) {
        unset($_SESSION['temp_login']);
        header("Location: login.php?error=" . urlencode("Mã xác thực đã hết hạn. Vui lòng đăng nhập lại."));
        exit();
    }

    // 2. Kiểm tra mã OTP (So sánh tuyệt đối ===)
    if ($entered_otp === (string)$stored_otp) {
        // --- XÁC THỰC THÀNH CÔNG ---
        
        // Bảo mật: Tạo lại Session ID để chống tấn công Session Fixation
        session_regenerate_id(true);

        // Chuyển session tạm thành session chính thức
        $_SESSION['username'] = $_SESSION['temp_login']['username'];
        $_SESSION['id-user'] = $_SESSION['temp_login']['id'];
        // Sao chép cả Role (quan trọng cho phân quyền)
        if (isset($_SESSION['temp_login']['role'])) {
            $_SESSION['role'] = $_SESSION['temp_login']['role'];
        }
        
        // Xóa session tạm
        unset($_SESSION['temp_login']);
        
        // Chuyển hướng vào trang chủ
        header("Location: ../index.php?ls=1");
        exit();
    } else {
        // --- MÃ SAI ---
        $_SESSION['temp_login']['attempts']++;
        
        // Nếu sai quá 5 lần thì hủy bỏ phiên đăng nhập này
        if ($_SESSION['temp_login']['attempts'] >= 5) {
            unset($_SESSION['temp_login']);
            header("Location: login.php?error=" . urlencode("Bạn đã nhập sai quá 5 lần. Vui lòng đăng nhập lại."));
            exit();
        }

        header("Location: verify_otp.php?error=" . urlencode("Mã xác thực không đúng!"));
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>