<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('header.php');
require_once('../model/connect.php');

$isEditMode = false;
$id = null;
$room = ['name' => '', 'base_price' => '', 'capacity' => 2, 'size' => '', 'total_rooms' => 5, 'image_url' => '', 'description' => ''];
$pageTitle = 'Thêm Loại Phòng Mới';
$buttonText = 'Thêm Phòng';
$formAction = '_room_type-process.php';
$imageRequired = 'required';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $isEditMode = true;
    $id = $_GET['id'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM room_types WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result && mysqli_num_rows($result) > 0) {
        $room = mysqli_fetch_assoc($result);
        $pageTitle = 'Chỉnh Sửa Loại Phòng';
        $buttonText = 'Cập Nhật';
        $imageRequired = '';
    } else {
        header("Location: room_types.php"); exit();
    }
}

$error_message = $_SESSION['form_error'] ?? '';
unset($_SESSION['form_error']);
?>

<div class="product-form__container">
    <h1 class="product-form__header"><?php echo $pageTitle; ?></h1>
    <?php if ($error_message) : ?><div class="product-form__alert product-form__alert--error"><?php echo htmlspecialchars($error_message); ?></div><?php endif; ?>

    <form action="<?php echo $formAction; ?>" method="POST" enctype="multipart/form-data" class="product-form__form">
        <?php if ($isEditMode) : ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="hidden" name="current_image" value="<?php echo $room['image_url']; ?>">
        <?php endif; ?>

        <div class="product-form__group">
            <label class="product-form__label">Tên loại phòng</label>
            <input type="text" name="name" class="product-form__input" value="<?php echo htmlspecialchars($room['name']); ?>" required />
        </div>

        <div class="product-form__grid">
            <div class="product-form__group">
                <label class="product-form__label">Giá gốc (đ/đêm)</label>
                <input type="number" name="base_price" class="product-form__input" value="<?php echo $room['base_price']; ?>" required />
            </div>
            <div class="product-form__group">
                <label class="product-form__label">Sức chứa (người)</label>
                <input type="number" name="capacity" class="product-form__input" value="<?php echo $room['capacity']; ?>" required />
            </div>
        </div>

        <div class="product-form__grid">
            <div class="product-form__group">
                <label class="product-form__label">Diện tích (m2)</label>
                <input type="number" name="size" class="product-form__input" value="<?php echo $room['size']; ?>" />
            </div>
            <div class="product-form__group">
                <label class="product-form__label">Tổng số phòng</label>
                <input type="number" name="total_rooms" class="product-form__input" value="<?php echo $room['total_rooms']; ?>" required />
            </div>
        </div>

        <div class="product-form__group">
            <label class="product-form__label">Hình ảnh</label>
            <?php if ($isEditMode && !empty($room['image_url'])) : ?>
                <div class="product-form__current-image">
                    <img src="<?php echo "../../" . htmlspecialchars($room['image_url']); ?>">
                </div>
            <?php endif; ?>
            <input type="file" name="image" class="product-form__file-input" <?php echo $imageRequired; ?>>
        </div>

        <div class="product-form__group">
            <label class="product-form__label">Mô tả chi tiết</label>
            <textarea name="description" class="product-form__textarea" rows="5"><?php echo htmlspecialchars($room['description']); ?></textarea>
        </div>

        <div class="product-form__actions">
            <button type="submit" name="<?php echo $isEditMode ? 'edit' : 'add'; ?>" class="product-form__button product-form__button--submit"><?php echo $buttonText; ?></button>
            <a href="room_types.php" class="product-form__button product-form__button--cancel">Hủy</a>
        </div>
    </form>
</div>