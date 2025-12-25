<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('header.php'); 
require_once('../model/connect.php');

if (!isset($_GET['id'])) {
    echo "<script>window.location.href='bookings.php';</script>";
    exit();
}

$id = $_GET['id'];

// Xử lý cập nhật trạng thái
if (isset($_POST['update_status'])) {
    $status = $_POST['status'];
    $sql_update = "UPDATE bookings SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt, "ii", $status, $id);
    mysqli_stmt_execute($stmt);
    echo "<script>alert('Cập nhật trạng thái thành công!'); window.location.href='booking_detail.php?id=$id';</script>";
}

// Lấy thông tin booking
$sql = "SELECT * FROM bookings WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Lấy chi tiết phòng
$sql_details = "SELECT bd.*, rt.name, rt.image_url 
                FROM booking_details bd 
                JOIN room_types rt ON bd.room_type_id = rt.id 
                WHERE bd.booking_id = ?";
$stmt_details = mysqli_prepare($conn, $sql_details);
mysqli_stmt_bind_param($stmt_details, "i", $id);
mysqli_stmt_execute($stmt_details);
$details = mysqli_stmt_get_result($stmt_details);
?>

<div class="detail-view__container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 class="detail-view__header">Chi tiết đơn #<?php echo $booking['id']; ?></h1>
        <a href="bookings.php" class="detail-view__button detail-view__button--back"><i class="fa fa-arrow-left"></i> Quay lại</a>
    </div>

    <div class="detail-view__grid">
        <!-- Thông tin khách hàng & Phòng -->
        <div class="detail-view__card">
            <h3 class="detail-view__sub-header">Thông tin khách hàng</h3>
            <div class="detail-view__info-grid">
                <div class="detail-view__info-item">
                    <span class="detail-view__label">Họ tên:</span>
                    <span class="detail-view__value"><?php echo htmlspecialchars($booking['fullname']); ?></span>
                </div>
                <div class="detail-view__info-item">
                    <span class="detail-view__label">Email:</span>
                    <span class="detail-view__value"><?php echo htmlspecialchars($booking['email']); ?></span>
                </div>
                <div class="detail-view__info-item">
                    <span class="detail-view__label">SĐT:</span>
                    <span class="detail-view__value"><?php echo htmlspecialchars($booking['phone']); ?></span>
                </div>
                <div class="detail-view__info-item">
                    <span class="detail-view__label">Địa chỉ:</span>
                    <span class="detail-view__value"><?php echo htmlspecialchars($booking['address']); ?></span>
                </div>
            </div>
            <div class="detail-view__info-item--full">
                <span class="detail-view__label">Ghi chú:</span>
                <span class="detail-view__value"><?php echo nl2br(htmlspecialchars($booking['note'])); ?></span>
            </div>
            
            <h3 class="detail-view__sub-header" style="margin-top: 30px;">Chi tiết phòng đặt</h3>
            <table class="orders__table">
                <thead>
                    <tr>
                        <th>Phòng</th>
                        <th>Số lượng</th>
                        <th>Giá gốc</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($details)) { ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <img src="../../<?php echo $row['image_url']; ?>" class="orders__product-image" style="margin-right: 10px;">
                                <?php echo htmlspecialchars($row['name']); ?>
                            </div>
                        </td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo number_format($row['price']); ?> đ</td>
                        <td><?php echo number_format($row['price'] * $row['quantity']); ?> đ</td>
                    </tr>
                    <?php } ?>
                    <tr class="orders__total-row">
                        <td colspan="3">Tổng tiền</td>
                        <td><?php echo number_format($booking['total_price']); ?> đ</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Thông tin đơn hàng & Cập nhật -->
        <div class="detail-view__card">
            <h3 class="detail-view__sub-header">Trạng thái đơn</h3>
            <div class="detail-view__form-group">
                <span class="detail-view__label">Ngày tạo:</span>
                <span class="detail-view__value"><?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?></span>
            </div>
            <div class="detail-view__form-group">
                <span class="detail-view__label">Check-in:</span>
                <span class="detail-view__value"><?php echo date('d/m/Y', strtotime($booking['check_in'])); ?></span>
            </div>
            <div class="detail-view__form-group">
                <span class="detail-view__label">Check-out:</span>
                <span class="detail-view__value"><?php echo date('d/m/Y', strtotime($booking['check_out'])); ?></span>
            </div>
            
            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
            
            <form method="POST">
                <div class="detail-view__form-group">
                    <label class="detail-view__label">Cập nhật trạng thái:</label>
                    <select name="status" class="detail-view__select">
                        <option value="0" <?php echo $booking['status'] == 0 ? 'selected' : ''; ?>>Chờ xử lý</option>
                        <option value="1" <?php echo $booking['status'] == 1 ? 'selected' : ''; ?>>Đã xác nhận</option>
                        <option value="2" <?php echo $booking['status'] == 2 ? 'selected' : ''; ?>>Đã Check-in</option>
                        <option value="3" <?php echo $booking['status'] == 3 ? 'selected' : ''; ?>>Đã Check-out</option>
                        <option value="4" <?php echo $booking['status'] == 4 ? 'selected' : ''; ?>>Hủy đơn</option>
                    </select>
                </div>
                <button type="submit" name="update_status" class="products__add-button" style="width: 100%; text-align: center; border: none; cursor: pointer;">Cập nhật</button>
            </form>
        </div>
    </div>
</div>