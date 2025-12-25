<?php
require_once('connect.php');
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Phòng Cao Cấp - NAD's HOTEL</title>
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
                        <h3 class="room-showcase__title">HẠNG PHÒNG SUITE & DELUXE</h3>
                    </div>
                    <div class="room-showcase__grid">
                        <?php
                        // Lấy phòng có giá >= 1.000.000
                        $sql = "SELECT id, image_url, name, base_price FROM room_types WHERE base_price >= 1000000";
                        $result = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($result) > 0) {
                            while ($kq = mysqli_fetch_assoc($result)) {
                        ?>
                                <div class="room-showcase__col">
                                    <div class="room-card">
                                        <div class="room-card__image-wrapper">
                                            <img class="room-card__image" src="<?php echo "../../" . $kq['image_url']; ?>" alt="<?php echo htmlspecialchars($kq['name']); ?>">
                                        </div>
                                        <div class="room-card__title"><?php echo htmlspecialchars($kq['name']); ?></div>
                                        <div class="room-card__price">Giá: <?php echo number_format($kq['base_price']); ?> đ/đêm</div>
                                        <div class="room-card__actions">
                                            <a href="_cart.php?id=<?php echo $kq['id']; ?>"><button type="button" class="room-card__button">Đặt phòng</button></a>
                                            <a href="detail.php?id=<?php echo $kq['id']; ?>"><button type="button" class="room-card__button">Chi tiết</button></a>
                                        </div>
                                    </div>
                                </div>
                        <?php
                            }
                        } else {
                            echo "<p style='text-align:center; width: 100%;'>Chưa có phòng nào trong danh mục này.</p>";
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