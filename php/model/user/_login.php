<?php
session_start();
require_once('../connect.php');
require_once('../send_mail.php');

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = md5(trim($_POST['password']));
    
    // Tìm user theo username HOẶC email và password (MD5)
    $sql = "SELECT * FROM users WHERE (username = ? OR email = ?) AND password = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $username, $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Tạo OTP cho đăng nhập
        $otp = rand(100000, 999999);
        
        // Lưu thông tin vào session tạm
        $_SESSION['temp_login'] = [
            'id' => $row['id'],
            'username' => $row['username'],
            'email' => $row['email'],
            'role' => $row['role'],
            'otp' => $otp,
            'otp_expiry' => time() + 300, // 5 phút
            'attempts' => 0
        ];

        // Gửi email xác thực đăng nhập (Nội dung khác với quên mật khẩu)
        $subject = "Mã xác thực đăng nhập - NAD's HOTEL";
        
        // Template Email chuyên nghiệp
        $content = '
        <div style="font-family: Helvetica, Arial, sans-serif; max-width: 600px; margin: 0 auto; background-color: #f4f4f4; padding: 20px;">
            <div style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <div style="background-color: #2c3e50; padding: 20px; text-align: center;">
                    <h1 style="color: #ffffff; margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 1px;">NAD\'s HOTEL</h1>
                </div>
                <div style="padding: 30px;">
                    <p style="font-size: 16px; color: #333333; margin-bottom: 20px;">Xin chào <strong>' . $row['fullname'] . '</strong>,</p>
                    <p style="font-size: 15px; color: #555555; line-height: 1.6;">Chúng tôi đã nhận được yêu cầu đăng nhập vào tài khoản của bạn. Để đảm bảo an toàn, vui lòng sử dụng mã xác thực (OTP) dưới đây để hoàn tất quá trình đăng nhập:</p>
                    
                    <div style="text-align: center; margin: 30px 0;">
                        <span style="display: inline-block; font-size: 28px; font-weight: bold; color: #e84393; background-color: #fff0f6; padding: 15px 30px; border: 2px dashed #e84393; border-radius: 8px; letter-spacing: 5px;">' . $otp . '</span>
                    </div>
                    
                    <p style="font-size: 14px; color: #777777; text-align: center;">Mã này sẽ hết hạn sau <strong>5 phút</strong>.</p>
                    
                    <div style="border-top: 1px solid #eeeeee; margin-top: 30px; padding-top: 20px;">
                        <p style="font-size: 13px; color: #999999; font-style: italic;">Nếu bạn không thực hiện yêu cầu này, vui lòng bỏ qua email này. Tài khoản của bạn vẫn an toàn.</p>
                    </div>
                </div>
                <div style="background-color: #f9f9f9; padding: 15px; text-align: center; font-size: 12px; color: #888888;">
                    <p style="margin: 5px 0;">&copy; ' . date("Y") . ' NAD\'s HOTEL. All rights reserved.</p>
                    <p style="margin: 0;">99 Tô Hiến Thành, Sơn Trà, Đà Nẵng</p>
                </div>
            </div>
        </div>';
        
        if (sendEmail($row['email'], $row['fullname'], $subject, $content)) {
            header("Location: verify_otp.php");
            exit();
        } else {
            $error = "Không thể gửi mã xác thực. Vui lòng thử lại sau.";
            header("Location: login.php?error=" . urlencode($error));
            exit();
        }
    } else {
        $error = "Tên đăng nhập hoặc mật khẩu không đúng!";
        header("Location: login.php?error=" . urlencode($error));
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>