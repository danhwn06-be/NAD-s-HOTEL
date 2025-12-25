<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('header.php');
require_once('../model/connect.php');

$id = null;
$promo = ['contents' => '', 'discount_percent' => '', 'end_date' => ''];
$title = 'Tạo Mã Giảm Giá';
$btnText = 'Tạo Mã';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM promotions WHERE id=$id");
    if ($row = mysqli_fetch_assoc($result)) {
        $promo = $row;
        $title = 'Cập Nhật Mã Giảm Giá';
        $btnText = 'Lưu Thay Đổi';
    }
}
?>

<div class="product-form__container">
    <h1 class="product-form__header"><?php echo $title; ?></h1>
    <form action="_promotion-process.php" method="POST" class="product-form__form">
        <?php if ($id): ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
        <?php endif; ?>

        <div class="product-form__group">
            <label class="product-form__label">Mã Code (VD: SALE50)</label>
            <input type="text" name="code" class="product-form__input" value="<?php echo htmlspecialchars($promo['contents']); ?>" required>
        </div>
        <div class="product-form__group">
            <label class="product-form__label">Phần trăm giảm (%)</label>
            <input type="number" name="percent" class="product-form__input" value="<?php echo $promo['discount_percent']; ?>" required min="1" max="100">
        </div>
        <div class="product-form__group">
            <label class="product-form__label">Ngày hết hạn</label>
            <input type="date" name="end_date" class="product-form__input" value="<?php echo $promo['end_date']; ?>" required>
        </div>

        <div class="product-form__actions">
            <button type="submit" name="save_promo" class="product-form__button product-form__button--submit"><?php echo $btnText; ?></button>
            <a href="promotions.php" class="product-form__button product-form__button--cancel">Hủy</a>
        </div>
    </form>
</div>