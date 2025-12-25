<?php
session_start();
require_once '../connect.php';
require_once '../send_mail.php';

if (isset($_POST['submit_forgot'])) {
    $input = trim($_POST['username_or_email']);

    // Kiểm tra user tồn tại (bằng email hoặc username)
    $sql = "SELECT * FROM users WHERE email = ? OR username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $input, $input);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        // Chống Spam: Kiểm tra nếu vừa gửi mã trong vòng 1 phút thì không gửi lại
        if (isset($_SESSION['temp_reset']) && (time() - ($_SESSION['temp_reset']['expire_time'] - 300)) < 60) {
            $error = "Vui lòng đợi 1 phút trước khi yêu cầu gửi lại mã.";
            header("Location: forgot_password.php?error=" . urlencode($error));
            exit();
        }

        // Tạo OTP
        $otp = rand(100000, 999999);
        
        // Lưu thông tin vào session tạm để verify
        $_SESSION['temp_reset'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'fullname' => $user['fullname'],
            'otp' => $otp,
            'expire_time' => time() + 300, // Hết hạn sau 5 phút
            'attempts' => 0 // Đếm số lần nhập sai
        ];

        // Gửi mail
        $subject = "Yêu cầu đặt lại mật khẩu - NAD's HOTEL";
        
        // Template Email chuyên nghiệp
        $content = '
        <div style="font-family: Helvetica, Arial, sans-serif; max-width: 600px; margin: 0 auto; background-color: #f4f4f4; padding: 20px;">
            <div style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <div style="background-color: #2c3e50; padding: 20px; text-align: center;">
                    <h1 style="color: #ffffff; margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 1px;">NAD\'s HOTEL</h1>
                </div>
                <div style="padding: 30px;">
                    <p style="font-size: 16px; color: #333333; margin-bottom: 20px;">Xin chào <strong>' . $user['fullname'] . '</strong>,</p>
                    <p style="font-size: 15px; color: #555555; line-height: 1.6;">Chúng tôi nhận được yêu cầu khôi phục mật khẩu cho tài khoản của bạn. Vui lòng sử dụng mã OTP dưới đây để đặt lại mật khẩu:</p>
                    
                    <div style="text-align: center; margin: 30px 0;">
                        <span style="display: inline-block; font-size: 28px; font-weight: bold; color: #e84393; background-color: #fff0f6; padding: 15px 30px; border: 2px dashed #e84393; border-radius: 8px; letter-spacing: 5px;">' . $otp . '</span>
                    </div>
                    
                    <p style="font-size: 14px; color: #777777; text-align: center;">Mã này sẽ hết hạn sau <strong>5 phút</strong>.</p>
                    
                    <div style="border-top: 1px solid #eeeeee; margin-top: 30px; padding-top: 20px;">
                        <p style="font-size: 13px; color: #999999; font-style: italic;">Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này hoặc liên hệ với chúng tôi ngay lập tức.</p>
                    </div>
                </div>
                <div style="background-color: #f9f9f9; padding: 15px; text-align: center; font-size: 12px; color: #888888;">
                    <p style="margin: 5px 0;">&copy; ' . date("Y") . ' NAD\'s HOTEL. All rights reserved.</p>
                    <p style="margin: 0;">99 Tô Hiến Thành, Sơn Trà, Đà Nẵng</p>
                </div>
            </div>
        </div>';
        
        if (sendEmail($user['email'], $user['fullname'], $subject, $content)) {
            header("Location: verify_reset_otp.php");
            exit();
        } else {
            $error = "Không thể gửi email. Vui lòng thử lại sau.";
            header("Location: forgot_password.php?error=" . urlencode($error));
            exit();
        }
    } else {
        $error = "Không tìm thấy tài khoản với thông tin này.";
        header("Location: forgot_password.php?error=" . urlencode($error));
        exit();
    }
} else {
    header("Location: forgot_password.php");
    exit();
}
?>