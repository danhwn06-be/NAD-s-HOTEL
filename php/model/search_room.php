<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('connect.php');

$checkin = isset($_GET['checkin']) ? $_GET['checkin'] : '';
$checkout = isset($_GET['checkout']) ? $_GET['checkout'] : '';
$guests = isset($_GET['guests']) ? (int)$_GET['guests'] : 1;

$result = null;
$totalnumber = 0;

if ($checkin && $checkout) {
    // Validate ngày tháng
    if (strtotime($checkin) >= strtotime($checkout)) {
        echo "<script>alert('Ngày trả phòng phải sau ngày nhận phòng!'); window.history.back();</script>";
        exit();
    }

    // LƯU VÀO SESSION ĐỂ CART VÀ CHECKOUT SỬ DỤNG
    $_SESSION['booking_dates'] = [
        'checkin' => $checkin,
        'checkout' => $checkout
    ];

    // Logic tìm phòng trống:
    // 1. Tìm số lượng phòng đã đặt cho mỗi loại phòng trong khoảng thời gian này
    // 2. So sánh với tổng số phòng (total_rooms) của loại đó
    
    // Query phức tạp để tính số phòng còn trống
    $sql = "SELECT rt.*, 
            (rt.total_rooms - COALESCE(booked.cnt, 0)) as available_rooms
            FROM room_types rt
            LEFT JOIN (
                SELECT bd.room_type_id, SUM(bd.quantity) as cnt
                FROM booking_details bd
                JOIN bookings b ON bd.booking_id = b.id
                WHERE b.status IN (0, 1, 2) -- 0: Pending, 1: Confirmed, 2: Checked-in
                AND (
                    (b.check_in < ? AND b.check_out > ?) -- Kiểm tra trùng lặp ngày
                )
                GROUP BY bd.room_type_id
            ) booked ON rt.id = booked.room_type_id
            -- Đảm bảo cột total_rooms và capacity tồn tại trong DB
            WHERE (rt.total_rooms - COALESCE(booked.cnt, 0)) > 0 
            AND rt.capacity >= ?";
            
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $checkout, $checkin, $guests);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($result) {
        $totalnumber = mysqli_num_rows($result);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Kết quả tìm phòng - NAD's HOTEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../css/model.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <?php include("header.php"); ?>

    <main class="main-content">
        <div class="container">
            <div class="room-showcase">
                <div class="room-showcase__section">
                    <div class="room-showcase__header">
                        <h3 class="room-showcase__title">Phòng Trống Từ <?php echo htmlspecialchars($checkin); ?> Đến <?php echo htmlspecialchars($checkout); ?></h3>
                    </div>
                    <div class="room-showcase__grid">
                        <?php
                        if ($totalnumber > 0) {
                            while ($kq = mysqli_fetch_assoc($result)) {
                        ?>
                                <div class="room-showcase__col">
                                    <div class="room-card">
                                        <div class="room-card__image-wrapper">
                                            <img class="room-card__image" src="<?php echo "../../" . $kq['image_url']; ?>" alt="<?php echo $kq['name']; ?>">
                                        </div>
                                        <div class="room-card__title">
                                            <?php echo $kq['name']; ?>
                                        </div>
                                        <div class="room-card__price">
                                            Giá: <?php echo number_format($kq['base_price']); ?> đ/đêm
                                        </div>
                                        <div style="font-size: 13px; color: green; margin-bottom: 10px;">
                                            Còn trống: <?php echo $kq['available_rooms']; ?> phòng
                                        </div>
                                        <div class="room-card__actions">
                                            <a href="_cart.php?id=<?php echo $kq['id']; ?>">
                                                <button type="button" class="room-card__button">
                                                    Đặt phòng
                                                </button>
                                            </a>
                                            <a href="detail.php?id=<?php echo $kq['id']; ?>">
                                                <button type="button" class="room-card__button">Chi tiết</button>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                        <?php
                            }
                        } else {
                            echo "<p style='text-align:center; width: 100%; padding: 30px;'>Rất tiếc, không còn phòng nào trống trong khoảng thời gian này hoặc không đủ sức chứa.</p>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>