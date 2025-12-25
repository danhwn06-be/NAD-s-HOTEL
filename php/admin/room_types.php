<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('header.php');
require_once('../model/connect.php');

$message = '';
$message_type = '';
if (isset($_SESSION['flash_message'])) {
    $message = $_SESSION['flash_message']['text'];
    $message_type = $_SESSION['flash_message']['type'];
    unset($_SESSION['flash_message']);
}
?>

<div class="products__container">
    <h1 class="products__header">Quản lý Loại Phòng</h1>

    <?php if ($message) : ?>
        <div class="products__alert products__alert--<?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <a href="_room_type-form.php" class="products__add-button">
        <i class="fa fa-plus"></i> Thêm loại phòng mới
    </a>

    <table class="products__table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên loại phòng</th>
                <th>Hình ảnh</th>
                <th>Giá gốc (đ)</th>
                <th>Sức chứa</th>
                <th>Tổng số phòng</th>
                <th class="products__table-actions">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM room_types ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $thumbImage = !empty($row['image_url']) ? "../../" . $row['image_url'] : "../../images/no-image.png";
            ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td class="products__table-image-cell">
                            <img src="<?php echo $thumbImage; ?>" class="products__table-product-image">
                        </td>
                        <td><?php echo number_format($row['base_price']); ?></td>
                        <td><?php echo $row['capacity']; ?> người</td>
                        <td><?php echo $row['total_rooms']; ?></td>
                        <td class="products__table-actions">
                            <a href="_room_type-form.php?id=<?php echo $row['id']; ?>" class="admin-btn admin-btn--blue">Sửa</a>
                            <a href="_room_type-delete.php?id=<?php echo $row['id']; ?>" class="admin-btn admin-btn--red" onclick="return confirm('Xóa loại phòng này?');">Xóa</a>
                        </td>
                    </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>Chưa có dữ liệu.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>