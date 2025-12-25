<?php
session_start();
$is_in_user_folder = true;

// Nếu không có session đăng ký tạm, quay về trang đăng ký
if (!isset($_SESSION['temp_register'])) {
    header("Location: register.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Xác thực Email - NAD's HOTEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../../css/model.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <?php include("../header.php"); ?>

    <div class="auth-container">
        <form class="auth-form" action="_verify_register.php" method="post">
            <h2 class="auth-form__title">Xác Thực Email</h2>
            <p style="text-align: center; margin-bottom: 20px; color: #666;">
                Mã xác thực đã được gửi đến: <strong><?php echo htmlspecialchars($_SESSION['temp_register']['email']); ?></strong>
            </p>

            <?php if(isset($_GET['error'])): ?>
                <p style="color: red; text-align: center; margin-bottom: 15px;"><?php echo htmlspecialchars($_GET['error']); ?></p>
            <?php endif; ?>

            <div class="auth-form__group">
                <div class="auth-form__input-wrapper">
                    <i class="fa fa-key auth-form__icon"></i>
                    <input type="text" name="code" class="auth-form__input" placeholder="Nhập mã 6 số" required style="text-align: center; letter-spacing: 5px; font-size: 20px; padding-right: 45px;" maxlength="6" />
                </div>
            </div>

            <button type="submit" name="verify_register" class="auth-form__button">Hoàn Tất Đăng Ký</button>
        </form>
    </div>
    <?php include("../footer.php"); ?>
</body>
</html>