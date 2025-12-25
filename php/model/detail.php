<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("connect.php");

// Validate ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$room = null;

if ($id > 0) {
    $sql = "SELECT * FROM room_types WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $room = mysqli_fetch_assoc($result);
}

if (!$room) {
    echo "<script>alert('Phòng không tồn tại hoặc đã bị xóa!'); window.location.href='index.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo htmlspecialchars($room['name']); ?> - NAD's HOTEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../css/model.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script type="text/javascript" src="../../js/model.js"></script>
</head>

<body>
    <?php include 'header.php'; ?>
    
    <main class="main-content">
        <div class="container">
            <div class="room-detail">
                <div class="room-detail__container">
                    <div class="room-detail__gallery">
                        <img class="room-detail__image" src="<?php echo "../../" . $room['image_url']; ?>" alt="<?php echo htmlspecialchars($room['name']); ?>">
                    </div>
                    <div class="room-detail__info">
                        <h1 class="room-detail__title"><?php echo htmlspecialchars($room['name']); ?></h1>
                        <hr class="room-detail__divider">
                        <div class="room-detail__price-box">
                            <p class="room-detail__price--current">Giá phòng: <?php echo number_format($room['base_price']); ?> đ/đêm</p>
                        </div>
                        <hr class="room-detail__divider">
                        <div class="room-detail__actions">
                            <a href="_cart.php?id=<?php echo $room['id']; ?>">
                                <button class="room-detail__button">Đặt phòng ngay</button>
                            </a>
                        </div>
                        <div class="room-detail__policies">
                            <p><strong>Tiện nghi & Chính sách:</strong></p>
                            <p><i class="fa fa-check-circle"></i> MIỄN PHÍ HỦY PHÒNG TRƯỚC 24H</p>
                            <p><i class="fa fa-check-circle"></i> THANH TOÁN TẠI KHÁCH SẠN</p>
                            <p><i class="fa fa-check-circle"></i> NHẬN PHÒNG TỪ 14:00</p>
                            <p><i class="fa fa-wifi"></i> WIFI TỐC ĐỘ CAO MIỄN PHÍ</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Rooms Section -->
            <div class="room-showcase" style="margin-top: 50px;">
                <div class="room-showcase__header">
                    <h3 class="room-showcase__title">CÓ THỂ BẠN SẼ THÍCH</h3>
                </div>
                <div class="room-showcase__grid">
                    <?php
                    // Lấy 4 phòng ngẫu nhiên khác phòng hiện tại
                    $sql_related = "SELECT * FROM room_types WHERE id != ? ORDER BY RAND() LIMIT 4";
                    $stmt_related = mysqli_prepare($conn, $sql_related);
                    mysqli_stmt_bind_param($stmt_related, "i", $id);
                    mysqli_stmt_execute($stmt_related);
                    $result_related = mysqli_stmt_get_result($stmt_related);
                    
                    if (mysqli_num_rows($result_related) > 0) {
                        while ($related = mysqli_fetch_assoc($result_related)) {
                    ?>
                        <div class="room-showcase__col">
                            <div class="room-card">
                                <div class="room-card__image-wrapper">
                                    <img class="room-card__image" src="<?php echo "../../" . $related['image_url']; ?>" alt="<?php echo htmlspecialchars($related['name']); ?>">
                                </div>
                                <div class="room-card__title">
                                    <?php echo htmlspecialchars($related['name']); ?>
                                </div>
                                <div class="room-card__price">
                                    Giá: <?php echo number_format($related['base_price']); ?> đ/đêm
                                </div>
                                <div class="room-card__actions">
                                    <a href="_cart.php?id=<?php echo $related['id']; ?>">
                                        <button type="button" class="room-card__button">Đặt phòng</button>
                                    </a>
                                    <a href="detail.php?id=<?php echo $related['id']; ?>">
                                        <button type="button" class="room-card__button">Chi tiết</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php 
                        }
                    } 
                    ?>
                </div>
            </div>
        </div>
    </main>

    <?php include "footer.php" ?>
</body>
</html>