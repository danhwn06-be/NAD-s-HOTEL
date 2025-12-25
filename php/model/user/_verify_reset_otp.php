<?php
session_start();

if (isset($_POST['verify_otp']) && isset($_SESSION['temp_reset'])) {
    $input_otp = trim($_POST['otp']);
    $session_otp = $_SESSION['temp_reset']['otp'];
    $expire_time = $_SESSION['temp_reset']['expire_time'];

    // 1. Kiểm tra hết hạn
    if (time() > $expire_time) {
        unset($_SESSION['temp_reset']);
        header("Location: forgot_password.php?error=Mã OTP đã hết hạn. Vui lòng thử lại.");
        exit();
    }

    // 2. Kiểm tra đúng mã
    if ($input_otp == $session_otp) {
        // Thành công: Cấp quyền đổi mật khẩu
        $_SESSION['allow_change_pass'] = $_SESSION['temp_reset']['id'];
        unset($_SESSION['temp_reset']); // Xóa session tạm
        header("Location: reset_password.php");
        exit();
    } else {
        // Sai mã: Tăng số lần thử
        $_SESSION['temp_reset']['attempts']++;
        
        // Nếu sai quá 5 lần thì hủy bỏ
        if ($_SESSION['temp_reset']['attempts'] >= 5) {
            unset($_SESSION['temp_reset']);
            header("Location: forgot_password.php?error=Bạn đã nhập sai quá 5 lần. Vui lòng yêu cầu mã mới.");
            exit();
        }

        header("Location: verify_reset_otp.php?error=Mã OTP không chính xác!");
        exit();
    }
} else {
    header("Location: forgot_password.php");
    exit();
}
?>