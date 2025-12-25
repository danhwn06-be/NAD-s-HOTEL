<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('header.php');

// --- Lấy dữ liệu thống kê ---

// 1. Tổng số phòng (từ bảng room_types)
$sql_total_rooms = "SELECT SUM(total_rooms) as total FROM room_types";
$result_total_rooms = mysqli_query($conn, $sql_total_rooms);
$total_rooms = mysqli_fetch_assoc($result_total_rooms)['total'] ?? 0;

// 2. Tổng số người dùng (Khách hàng)
$sql_total_users = "SELECT COUNT(id) as total FROM users WHERE role = 0";
$result_total_users = mysqli_query($conn, $sql_total_users);
$total_users = mysqli_fetch_assoc($result_total_users)['total'] ?? 0;

// 3. Tổng số đơn đặt phòng mới (status = 0: Chờ xử lý)
$sql_new_bookings = "SELECT COUNT(id) as total FROM bookings WHERE status = 0";
$result_new_bookings = mysqli_query($conn, $sql_new_bookings);
$new_bookings = mysqli_fetch_assoc($result_new_bookings)['total'] ?? 0;

// 4. Tổng doanh thu (từ các đơn không bị hủy: status != 4)
$sql_total_revenue = "SELECT SUM(total_price) as revenue FROM bookings WHERE status != 4";
$result_total_revenue = mysqli_query($conn, $sql_total_revenue);
$total_revenue = mysqli_fetch_assoc($result_total_revenue)['revenue'] ?? 0;

?>

<main>
    <h1 class="index__header">Tổng Quan Hệ Thống</h1>
    <div class="dashboard__grid">
        <!-- Card 1: Tổng số phòng -->
        <div class="dashboard__item dashboard__item--green">
            <div class="dashboard__number"><?php echo $total_rooms; ?></div>
            <div class="dashboard__label">Tổng Số Phòng</div>
        </div>

        <!-- Card 2: Tổng người dùng -->
        <div class="dashboard__item dashboard__item--yellow">
            <div class="dashboard__number"><?php echo $total_users; ?></div>
            <div class="dashboard__label">Khách Hàng</div>
        </div>

        <!-- Card 3: Đơn đặt phòng mới -->
        <div class="dashboard__item dashboard__item--blue">
            <div class="dashboard__number"><?php echo $new_bookings; ?></div>
            <div class="dashboard__label">Đặt Phòng Mới</div>
        </div>

        <!-- Card 4: Doanh thu -->
        <div class="dashboard__item dashboard__item--red">
            <div class="dashboard__number"><?php echo number_format($total_revenue); ?> đ</div>
            <div class="dashboard__label">Doanh Thu Ước Tính</div>
        </div>
    </div>

    <!-- Bảng đơn đặt phòng mới nhất -->
    <div class="admin-card" style="margin-top: 30px;">
        <h3>Đơn đặt phòng mới nhất</h3>
        <table class="orders__table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql_recent = "SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5";
                $result_recent = mysqli_query($conn, $sql_recent);
                $status_text = ['Chờ xử lý', 'Đã xác nhận', 'Đã Check-in', 'Đã Check-out', 'Đã hủy'];
                $badge_classes = ['badge--pending', 'badge--confirmed', 'badge--checkin', 'badge--checkout', 'badge--cancelled'];
                
                while ($row = mysqli_fetch_assoc($result_recent)) {
                    $badge_class = isset($badge_classes[$row['status']]) ? $badge_classes[$row['status']] : '';
                ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($row['check_in'])); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($row['check_out'])); ?></td>
                    <td><?php echo number_format($row['total_price']); ?> đ</td>
                    <td><span class="badge <?php echo $badge_class; ?>"><?php echo $status_text[$row['status']]; ?></span></td>
                    <td><a href="booking_detail.php?id=<?php echo $row['id']; ?>" class="admin-btn admin-btn--blue">Chi tiết</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>
