<?php
session_start();
$is_in_user_folder = true;

// Kiểm tra quyền đổi mật khẩu
if (!isset($_SESSION['allow_change_pass'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Đặt lại mật khẩu - NAD's HOTEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../../css/model.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <?php include("../header.php"); ?>

    <div class="auth-container">
        <form class="auth-form" action="_reset_password.php" method="post">
            <h2 class="auth-form__title">Đặt Lại Mật Khẩu</h2>

            <?php if(isset($_GET['error'])): ?>
                <p style="color: red; text-align: center; margin-bottom: 15px;"><?php echo htmlspecialchars($_GET['error']); ?></p>
            <?php endif; ?>

            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-lock auth-form__icon"></i>
                    <input type="password" name="new_password" class="auth-form__input" placeholder="Mật khẩu mới" required />
                </div>
            </div>
            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-lock auth-form__icon"></i>
                    <input type="password" name="confirm_password" class="auth-form__input" placeholder="Nhập lại mật khẩu mới" required />
                </div>
            </div>

            <button type="submit" name="change_pass" class="auth-form__button">Đổi Mật Khẩu</button>
        </form>
    </div>
    <?php include("../footer.php"); ?>
</body>
</html>