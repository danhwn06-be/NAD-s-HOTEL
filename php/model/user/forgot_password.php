<?php
session_start();
$is_in_user_folder = true;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Quên mật khẩu - FASHION SHOP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../../css/model.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <?php include("../header.php"); ?>

    <div class="auth-container">
        <form class="auth-form" action="_forgot_password.php" method="post">
            <h2 class="auth-form__title">Quên Mật Khẩu</h2>
            <p style="text-align: center; margin-bottom: 20px; color: #666;">
                Nhập email hoặc tên đăng nhập của bạn để tìm kiếm tài khoản.
            </p>

            <?php if(isset($_GET['error'])): ?>
                <p style="color: red; text-align: center; margin-bottom: 15px;"><?php echo htmlspecialchars($_GET['error']); ?></p>
            <?php endif; ?>

            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-user auth-form__icon"></i>
                    <input type="text" name="username_or_email" class="auth-form__input" placeholder="Email hoặc Tên đăng nhập" required />
                </div>
            </div>

            <button type="submit" name="submit_forgot" class="auth-form__button">Tiếp tục</button>
            
            <div class="auth-form__footer">
                <a href="login.php" class="auth-form__link">Quay lại đăng nhập</a>
            </div>
        </form>
    </div>
    <?php include("../footer.php"); ?>
</body>
</html>