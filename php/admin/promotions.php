<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('header.php');
require_once('../model/connect.php');

// Xử lý thêm mã
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_promo'])) {
    $code = $_POST['code'];
    $percent = $_POST['percent'];
    $end_date = $_POST['end_date'];
    
    $sql = "INSERT INTO promotions (contents, discount_percent, end_date) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sis", $code, $percent, $end_date);
    mysqli_stmt_execute($stmt);
    header("Location: promotions.php");
}

// Xử lý xóa mã
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM promotions WHERE id=$id");
    header("Location: promotions.php");
}
?>

<div class="products__container">
    <h1 class="products__header">Quản lý Mã Giảm Giá</h1>

    <div class="card" style="margin-bottom: 20px;">
        <h3>Tạo Mã Mới</h3>
        <form method="POST" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <input type="text" name="code" placeholder="Mã (VD: SALE50)" class="product-form__input" style="width: 150px;" required>
            <input type="number" name="percent" placeholder="% Giảm" class="product-form__input" style="width: 100px;" required>
            <input type="date" name="end_date" class="product-form__input" style="width: auto;" required>
            <button type="submit" name="add_promo" class="btn btn-green">Tạo Mã</button>
        </form>
    </div>

    <table class="products__table">
        <thead>
            <tr>
                <th>Mã Code</th>
                <th>Giảm giá</th>
                <th>Hạn sử dụng</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM promotions ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)) {
                $is_expired = strtotime($row['end_date']) < time();
            ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($row['contents']); ?></strong></td>
                    <td><?php echo $row['discount_percent']; ?>%</td>
                    <td><?php echo date('d/m/Y', strtotime($row['end_date'])); ?></td>
                    <td><?php echo $is_expired ? '<span style="color:red">Hết hạn</span>' : '<span style="color:green">Đang chạy</span>'; ?></td>
                    <td>
                        <a href="_promotion-form.php?id=<?php echo $row['id']; ?>" class="admin-btn admin-btn--blue">Sửa</a>
                        <a href="_promotion-process.php?delete=<?php echo $row['id']; ?>" class="admin-btn admin-btn--red" onclick="return confirm('Xóa mã này?');">Xóa</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>