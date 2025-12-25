<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('header.php');
require_once('../model/connect.php');
?>

<div class="orders__container">
    <h1 class="orders__header">Quản lý Đặt phòng</h1>
    
    <table class="orders__table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Ngày đặt</th>
                <th>Lịch trình</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th class="orders__table-actions">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM bookings ORDER BY created_at DESC";
            $result = mysqli_query($conn, $sql);
            $status_text = ['Chờ xử lý', 'Đã xác nhận', 'Đã Check-in', 'Đã Check-out', 'Đã hủy'];
            $status_class = ['orders__status--pending', 'orders__status--completed', 'users__status--active', 'users__status--admin', 'orders__status--cancelled'];
            
            while ($row = mysqli_fetch_assoc($result)) {
                $st_class = isset($status_class[$row['status']]) ? $status_class[$row['status']] : '';
            ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td>
                    <strong><?php echo htmlspecialchars($row['fullname']); ?></strong><br>
                    <small style="color: #666;"><?php echo htmlspecialchars($row['phone']); ?></small>
                </td>
                <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                <td>
                    <span style="color: #2ecc71;">In:</span> <?php echo date('d/m/Y', strtotime($row['check_in'])); ?> <br>
                    <span style="color: #e74c3c;">Out:</span> <?php echo date('d/m/Y', strtotime($row['check_out'])); ?>
                </td>
                <td><strong><?php echo number_format($row['total_price']); ?> đ</strong></td>
                <td><span class="orders__status <?php echo $st_class; ?>"><?php echo $status_text[$row['status']]; ?></span></td>
                <td class="orders__table-actions">
                    <a href="booking_detail.php?id=<?php echo $row['id']; ?>" class="admin-btn admin-btn--blue">Chi tiết</a>
                    <a href="_booking-process.php?delete=<?php echo $row['id']; ?>" class="admin-btn admin-btn--red" onclick="return confirm('Bạn có chắc muốn xóa đơn này? Hành động này không thể hoàn tác.');">Xóa</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>