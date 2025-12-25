<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('connect.php');
$prd = 0;
if (isset($_SESSION['cart'])) {
    $prd = count($_SESSION['cart']);
}

if (isset($_SESSION['order_success_message'])) {
    echo "<script>alert('" . htmlspecialchars($_SESSION['order_success_message']) . "');</script>";
    unset($_SESSION['order_success_message']);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>NAD's HOTEL | Hệ thống đặt phòng khách sạn</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../css/model.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script type="text/javascript" src="../../js/model.js"></script>
    <!-- Swiper.js -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
</head>

<body>
    <!-- <a href="#" class="back-to-top"><i class="fa fa-arrow-up"></i></a> -->

    <?php
    include("header.php");
    ?>

    <!-- HOTEL HERO SECTION: SLIDER -->
    <div class="hotel-hero">
        <?php include("slider.php"); ?>
    </div>

    <?php include("banner.php"); ?>

    <main class="main-content">
        <!-- PRODUCT LISTTING | SẢN PHẨM MỚI -->
        <div class="container">
            <div class="room-showcase">
                <div class="room-showcase__section">
                    <div class="room-showcase__header">
                        <h3 class="room-showcase__title">KHÔNG GIAN NGHỈ DƯỠNG</h3>
                    </div>
                    <div class="room-showcase__grid">
                        <?php
                        $sql = "SELECT id, image_url, name, base_price FROM room_types ORDER BY id DESC LIMIT 4";
                        $result = mysqli_query($conn, $sql);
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
                        <?php } ?>
                    </div>
                </div>

                <!-- PRODUCT LISTTING | PHÒNG CAO CẤP -->
                <div class="room-showcase__section">
                    <div class="room-showcase__header">
                        <h3 class="room-showcase__title">HẠNG PHÒNG SUITE & DELUXE</h3>
                    </div>
                    <div class="room-showcase__grid">
                        <?php
                        $sql = "SELECT id, image_url, name, base_price FROM room_types WHERE base_price >= 1000000 LIMIT 8";
                        $result = mysqli_query($conn, $sql);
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
                                    <div class="room-card__actions">
                                        <a href="_cart.php?id=<?php echo $kq['id']; ?>">
                                            <button type="button" class="room-card__button">
                                                Đặt phòng
                                            </button>
                                        </a>
                                        <a href="detail.php?id=<?php echo $kq['id']; ?>">
                                            <button type="button" class="room-card__button">Chi Tiết</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <!-- PRODUCT LISTTING | PHÒNG TIÊU CHUẨN -->
                <div class="room-showcase__section">
                    <div class="room-showcase__header">
                        <h3 class="room-showcase__title">HẠNG PHÒNG STANDARD</h3>
                    </div>
                    <div class="room-showcase__grid">
                        <?php
                        $sql = "SELECT id, image_url, name, base_price FROM room_types WHERE base_price < 1000000 LIMIT 8";
                        $result = mysqli_query($conn, $sql);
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
                                    <div class="room-card__actions">
                                        <a href="_cart.php?id=<?php echo $kq['id']; ?>">
                                            <button type="button" class="room-card__button">
                                                Đặt phòng
                                            </button>
                                        </a>
                                        <a href="detail.php?id=<?php echo $kq['id']; ?>">
                                            <button type="button" class="room-card__button">Chi Tiết</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Initialize Swiper -->
    <script>
        var swiper = new Swiper(".hotel-slider", {
            loop: true,
            autoplay: {
                delay: 5000,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
        });
    </script>
</body>

<?php 
//include "partner.php";
include "footer.php";
?>