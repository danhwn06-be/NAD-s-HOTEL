<?php
session_start();
$is_in_user_folder = true; // Biến cờ để header nhận biết đang ở thư mục con
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Đăng nhập - NAD's HOTEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../../css/model.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <?php include("../header.php"); ?>

    <div class="auth-container">
        <form action="_login.php" method="POST" class="auth-form">
            <h2 class="auth-form__title">Đăng Nhập</h2>
            
            <?php if (isset($_GET['error'])): ?>
                <div style="color: red; text-align: center; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-user auth-form__icon"></i>
                    <input type="text" name="username" class="auth-form__input" placeholder="Tên đăng nhập hoặc Email" required>
                </div>
            </div>
            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-lock auth-form__icon"></i>
                    <input type="password" name="password" class="auth-form__input" placeholder="Mật khẩu" required>
                </div>
                <div style="text-align: right; margin-top: 10px;">
                    <a href="forgot_password.php" class="auth-form__link auth-form__link--subtle">Quên mật khẩu?</a>
                </div>
            </div>
            <button type="submit" name="login" class="auth-form__button">Đăng Nhập</button>
            <div class="auth-form__footer">
                Bạn chưa có tài khoản? <a href="register.php" class="auth-form__link">Đăng ký ngay</a>
            </div>
        </form>
    </div>

    <?php include("../footer.php"); ?>
</body>
</html>