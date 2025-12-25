<?php
session_start();
$is_in_user_folder = true;

// Nếu không có session reset, quay về trang quên mật khẩu
if (!isset($_SESSION['temp_reset'])) {
    header("Location: forgot_password.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Xác thực OTP - NAD's HOTEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../../css/model.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <?php include("../header.php"); ?>

    <div class="auth-container">
        <form class="auth-form" action="_verify_reset_otp.php" method="post">
            <h2 class="auth-form__title">Nhập Mã Xác Thực</h2>
            <p style="text-align: center; margin-bottom: 20px; color: #666;">
                Mã OTP đã được gửi đến email: <strong><?php echo htmlspecialchars($_SESSION['temp_reset']['email']); ?></strong>
            </p>

            <?php if(isset($_GET['error'])): ?>
                <p style="color: red; text-align: center; margin-bottom: 15px;"><?php echo htmlspecialchars($_GET['error']); ?></p>
            <?php endif; ?>

            <div class="auth-form__group">
                <input type="text" name="otp" class="auth-form__input" placeholder="Nhập mã 6 số" required style="text-align: center; letter-spacing: 5px; font-size: 20px;" maxlength="6" />
            </div>

            <button type="submit" name="verify_otp" class="auth-form__button">Xác Thực</button>
        </form>
    </div>
    <?php include("../footer.php"); ?>
</body>
</html>