<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('header.php');
require_once('../model/connect.php');
?>

<div class="products__container">
    <h1 class="products__header">Quản lý Banner Quảng Cáo</h1>

    <a href="_banner-form.php" class="products__add-button">
        <i class="fa fa-plus"></i> Thêm Banner Mới
    </a>

    <table class="products__table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên Banner</th>
                <th>Hình ảnh</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM banners ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><img src="../../<?php echo $row['image']; ?>" style="height: 100px; object-fit: cover;"></td>
                    <td>
                        <a href="_banner-form.php?id=<?php echo $row['id']; ?>" class="admin-btn admin-btn--blue">Sửa</a>
                        <a href="_slide-process.php?delete_id=<?php echo $row['id']; ?>&type=banner" class="admin-btn admin-btn--red" onclick="return confirm('Xóa banner này?');">Xóa</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>