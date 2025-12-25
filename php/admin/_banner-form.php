<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('header.php');
require_once('../model/connect.php');

$id = null;
$banner = ['name' => '', 'image' => ''];
$title = 'Thêm Banner Mới';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM banners WHERE id=$id");
    if ($row = mysqli_fetch_assoc($result)) {
        $banner = $row;
        $title = 'Cập Nhật Banner';
    }
}
?>
<div class="product-form__container">
    <h1 class="product-form__header"><?php echo $title; ?></h1>
    <form action="_slide-process.php" method="POST" enctype="multipart/form-data" class="product-form__form">
        <?php if ($id): ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="hidden" name="current_image" value="<?php echo $banner['image']; ?>">
        <?php endif; ?>
        
        <div class="product-form__group">
            <label class="product-form__label">Tên Banner</label>
            <input type="text" name="name" class="product-form__input" value="<?php echo htmlspecialchars($banner['name']); ?>" required>
        </div>
        <div class="product-form__group">
            <label class="product-form__label">Hình ảnh</label>
            <?php if ($banner['image']): ?>
                <div class="product-form__current-image"><img src="../../<?php echo $banner['image']; ?>"></div>
            <?php endif; ?>
            <input type="file" name="image" class="product-form__file-input" <?php echo $id ? '' : 'required'; ?>>
        </div>
        <div class="product-form__actions">
            <button type="submit" name="save_banner" class="product-form__button product-form__button--submit">Lưu</button>
            <a href="banners.php" class="product-form__button product-form__button--cancel">Hủy</a>
        </div>
    </form>
</div>