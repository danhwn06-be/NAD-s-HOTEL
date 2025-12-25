<?php
session_start();
require_once '../connect.php';
require_once '../send_mail.php';

if (isset($_POST['register'])) {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $repassword = trim($_POST['repassword']);

    if ($password != $repassword) {
        $error = "Mật khẩu nhập lại không khớp!";
        header("Location: register.php?error=" . urlencode($error));
        exit();
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Địa chỉ Email không hợp lệ!";
        header("Location: register.php?error=" . urlencode($error));
        exit();
    } else {
        // Kiểm tra username hoặc email đã tồn tại chưa
        $check_sql = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt_check = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($stmt_check, "ss", $username, $email);
        mysqli_stmt_execute($stmt_check);
        $result_check = mysqli_stmt_get_result($stmt_check);

        if (mysqli_num_rows($result_check) > 0) {
            $error = "Tên đăng nhập hoặc Email đã tồn tại!";
            header("Location: register.php?error=" . urlencode($error));
            exit();
        } else {
            $password_hash = md5($password);
            
            // --- THAY ĐỔI: KHÔNG INSERT NGAY MÀ GỬI MAIL XÁC THỰC ---
            
            // 1. Tạo mã xác thực
            $verification_code = rand(100000, 999999);

            // 2. Lưu thông tin đăng ký vào Session tạm
            $_SESSION['temp_register'] = [
                'username' => $username,
                'password' => $password_hash, // Lưu pass đã mã hóa
                'fullname' => $fullname,
                'email' => $email,
                'phone' => $phone,
                'code' => $verification_code,
                'expire_time' => time() + 300 // 5 phút
            ];

            // 3. Gửi email xác thực
            $subject = "Xác thực đăng ký tài khoản - NAD's HOTEL";
            $content = '
            <div style="font-family: Helvetica, Arial, sans-serif; max-width: 600px; margin: 0 auto; background-color: #f4f4f4; padding: 20px;">
                <div style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    <div style="background-color: #2c3e50; padding: 20px; text-align: center;">
                        <h1 style="color: #ffffff; margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 1px;">NAD\'s HOTEL</h1>
                    </div>
                    <div style="padding: 30px;">
                        <p style="font-size: 16px; color: #333333;">Xin chào <strong>' . $fullname . '</strong>,</p>
                        <p style="font-size: 15px; color: #555555;">Cảm ơn bạn đã đăng ký tài khoản. Vui lòng nhập mã xác thực dưới đây để hoàn tất quá trình đăng ký:</p>
                        <div style="text-align: center; margin: 30px 0;">
                            <span style="display: inline-block; font-size: 28px; font-weight: bold; color: #e84393; background-color: #fff0f6; padding: 15px 30px; border: 2px dashed #e84393; border-radius: 8px; letter-spacing: 5px;">' . $verification_code . '</span>
                        </div>
                        <p style="font-size: 14px; color: #777777; text-align: center;">Mã này có hiệu lực trong <strong>5 phút</strong>.</p>
                    </div>
                </div>
            </div>';

            if (sendEmail($email, $fullname, $subject, $content)) {
                header("Location: verify_register.php");
                exit();
            } else {
                $error = "Không thể gửi email xác thực. Vui lòng thử lại!";
                header("Location: register.php?error=" . urlencode($error));
                exit();
            }
        }
    }
}
header("Location: register.php");
exit();
?>