<?php
session_start();
$is_in_user_folder = true;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Đăng ký - NAD's HOTEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../../css/model.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <?php include("../header.php"); ?>

    <div class="auth-container">
        <form action="_register.php" method="POST" class="auth-form">
            <h2 class="auth-form__title">Đăng Ký Tài Khoản</h2>
            
            <?php if (isset($_GET['error'])): ?>
                <div style="color: red; text-align: center; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-user auth-form__icon"></i>
                    <input type="text" name="fullname" class="auth-form__input" placeholder="Họ và tên đầy đủ" required>
                </div>
            </div>
            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-id-card-o auth-form__icon"></i>
                    <input type="text" name="username" class="auth-form__input" placeholder="Tên đăng nhập" required>
                </div>
            </div>
            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-envelope auth-form__icon"></i>
                    <input type="email" name="email" class="auth-form__input" placeholder="Email" required>
                </div>
            </div>
            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-phone auth-form__icon"></i>
                    <input type="text" name="phone" class="auth-form__input" placeholder="Số điện thoại" required>
                </div>
            </div>
            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-lock auth-form__icon"></i>
                    <input type="password" name="password" class="auth-form__input" placeholder="Mật khẩu" required>
                </div>
            </div>
            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-lock auth-form__icon"></i>
                    <input type="password" name="repassword" class="auth-form__input" placeholder="Nhập lại mật khẩu" required>
                </div>
            </div>

            <button type="submit" name="register" class="auth-form__button">Đăng Ký</button>
            <div class="auth-form__footer">
                Đã có tài khoản? <a href="login.php" class="auth-form__link">Đăng nhập</a>
            </div>
        </form>
    </div>

    <?php include("../footer.php"); ?>
</body>
</html>