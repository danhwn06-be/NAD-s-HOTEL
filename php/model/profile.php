<?php
session_start();
require_once('connect.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['id-user'])) {
    header("Location: user/login.php");
    exit();
}

$user_id = $_SESSION['id-user'];
$message = "";
$view = isset($_GET['view']) ? $_GET['view'] : 'info'; // Mặc định xem thông tin

// Xử lý cập nhật thông tin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    // Không cho sửa email và username để đảm bảo an toàn, hoặc cần logic riêng
    
    $sql_update = "UPDATE users SET fullname = ?, phone = ?, address = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt, "sssi", $fullname, $phone, $address, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = "Cập nhật thông tin thành công!";
        // Cập nhật lại session nếu cần thiết (ví dụ nếu có lưu fullname trong session)
    } else {
        $message = "Có lỗi xảy ra: " . mysqli_error($conn);
    }
}

// Lấy thông tin user
$sql_user = "SELECT * FROM users WHERE id = ?";
$stmt_user = mysqli_prepare($conn, $sql_user);
    mysqli_stmt_bind_param($stmt_user, "i", $user_id);
mysqli_stmt_execute($stmt_user);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_user));

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Hồ sơ của tôi - NAD's HOTEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../css/model.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <?php include("header.php"); ?>

    <div class="container">
        <div class="profile-container">
            <!-- Sidebar Menu -->
            <div class="profile-sidebar">
                <div class="profile-user-info">
                    <div class="profile-avatar">
                        <i class="fa fa-user"></i>
                    </div>
                    <h3 class="profile-name"><?php echo htmlspecialchars($user['fullname']); ?></h3>
                    <p class="profile-email"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <ul class="profile-menu">
                    <li>
                        <a href="profile.php?view=info" class="<?php echo $view == 'info' ? 'active' : ''; ?>">
                            <i class="fa fa-id-card"></i> Thông tin tài khoản
                        </a>
                    </li>
                    <li>
                        <a href="profile.php?view=history" class="<?php echo $view == 'history' ? 'active' : ''; ?>">
                            <i class="fa fa-history"></i> Lịch sử đặt phòng
                        </a>
                    </li>
                    <li>
                        <a href="user/logout.php" class="logout-link">
                            <i class="fa fa-sign-out"></i> Đăng xuất
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="profile-content">
                <?php if ($message): ?>
                    <div class="profile-alert"><?php echo $message; ?></div>
                <?php endif; ?>

                <?php if ($view == 'info'): ?>
                    <h2 class="profile-title">Cập nhật thông tin</h2>
                    <form action="profile.php?view=info" method="POST" class="profile-form">
                        <div class="profile-form-group">
                            <label>Tên đăng nhập</label>
                            <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled style="background: #f0f0f0;">
                        </div>
                        <div class="profile-form-group">
                            <label>Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background: #f0f0f0;">
                        </div>
                        <div class="profile-form-group">
                            <label>Họ và tên</label>
                            <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                        </div>
                        <div class="profile-form-group">
                            <label>Số điện thoại</label>
                            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                        <div class="profile-form-group">
                            <label>Địa chỉ</label>
                            <input type="text" name="address" value="<?php echo htmlspecialchars($user['address']); ?>">
                        </div>
                        <button type="submit" name="update_profile" class="profile-btn">Lưu thay đổi</button>
                    </form>

                <?php elseif ($view == 'history'): ?>
                    <h2 class="profile-title">Lịch sử đặt phòng</h2>
                    <?php
                    // Lấy danh sách đơn đặt phòng
                    $sql_history = "SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC";
                    $stmt_hist = mysqli_prepare($conn, $sql_history);
                    mysqli_stmt_bind_param($stmt_hist, "i", $user_id);
                    mysqli_stmt_execute($stmt_hist);
                    $result_hist = mysqli_stmt_get_result($stmt_hist);
                    
                    if (mysqli_num_rows($result_hist) > 0):
                    ?>
                        <div class="history-list">
                            <?php while ($booking = mysqli_fetch_assoc($result_hist)): 
                                $status_text = '';
                                $status_class = '';
                                switch ($booking['status']) {
                                    case 0: $status_text = 'Chờ xác nhận'; $status_class = 'pending'; break;
                                    case 1: $status_text = 'Đã xác nhận'; $status_class = 'confirmed'; break;
                                    case 2: $status_text = 'Đã Check-in'; $status_class = 'checkin'; break;
                                    case 3: $status_text = 'Đã Check-out'; $status_class = 'checkout'; break;
                                    case 4: $status_text = 'Đã hủy'; $status_class = 'cancelled'; break;
                                }
                            ?>
                            <div class="history-item">
                                <div class="history-header">
                                    <span class="history-id">Mã đơn: #<?php echo $booking['id']; ?></span>
                                    <span class="history-date"><?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?></span>
                                    <span class="history-status status-<?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                                </div>
                                <div class="history-body">
                                    <p><strong>Ngày nhận:</strong> <?php echo date('d/m/Y', strtotime($booking['check_in'])); ?> - <strong>Ngày trả:</strong> <?php echo date('d/m/Y', strtotime($booking['check_out'])); ?></p>
                                    <p><strong>Tổng tiền:</strong> <span class="price"><?php echo number_format($booking['total_price']); ?> đ</span></p>
                                    
                                    <div class="history-rooms">
                                        <strong>Phòng đã đặt:</strong>
                                        <ul>
                                            <?php
                                            // Lấy chi tiết phòng cho đơn này
                                            $sql_details = "SELECT bd.*, rt.name 
                                                            FROM booking_details bd 
                                                            JOIN room_types rt ON bd.room_type_id = rt.id 
                                                            WHERE bd.booking_id = ?";
                                            $stmt_details = mysqli_prepare($conn, $sql_details);
                                            mysqli_stmt_bind_param($stmt_details, "i", $booking['id']);
                                            mysqli_stmt_execute($stmt_details);
                                            $res_details = mysqli_stmt_get_result($stmt_details);
                                            while($detail = mysqli_fetch_assoc($res_details)) {
                                                echo "<li>" . $detail['name'] . " x " . $detail['quantity'] . "</li>";
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p>Bạn chưa có đơn đặt phòng nào.</p>
                        <a href="index.php" class="profile-btn" style="display:inline-block; text-align:center; width:auto;">Đặt phòng ngay</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include("footer.php"); ?>
</body>
</html>