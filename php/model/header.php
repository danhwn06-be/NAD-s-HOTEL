<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL ^ E_DEPRECATED);

// Sử dụng __DIR__ để luôn trỏ đúng file connect.php dù header được include ở đâu
require_once(__DIR__ . '/connect.php');

// Xử lý đường dẫn tương đối cho các link trong header
$path_prefix = isset($is_in_user_folder) && $is_in_user_folder ? '../../' : ''; // Nếu ở trong folder user thì lùi ra 2 cấp (php/model/user -> php/model -> root)
// Chỉnh lại: Header nằm ở php/model. User nằm ở php/model/user.
// Nếu file chạy là index.php (php/model), link là "user/login.php".
// Nếu file chạy là user/login.php (php/model/user), link về index phải là "../index.php".

$link_prefix = isset($is_in_user_folder) && $is_in_user_folder ? '../' : '';

$prd = 0;
if (isset($_SESSION['cart'])) {
    $prd = count($_SESSION['cart']);
}

if (isset($_GET['ls'])) {
    echo "<script type=\"text/javascript\">alert(\"Bạn đã đăng nhập thành công!\");</script>";
}
?>

<header>
    <div class="header__top-bar wow bounceIn" data-wow-delay="0.1s">
        <div class="header__social">
            <a href="https://www.facebook.com/" target="_blank" title="facebook"><i class="fa fa-facebook"></i></a>
            <a href="https://twitter.com/" target="_blank" title="twitter"><i class="fa fa-twitter"></i></a>
            <a href="https://www.youtube.com/" target="_blank" title="youtube"><i class="fa fa-youtube"></i></a>
            <a href="https://linkedin.com/" target="_blank" title="linkedin"><i class="fa fa-linkedin"></i></a>
        </div>
    </div>
    <div class="header__main container">
        <div class="header__logo">
            <a href="<?php echo $link_prefix; ?>index.php" title="NAD's HOTEL"> <img src="<?php echo $link_prefix; ?>../../images/logohong.png"> </a>
        </div>
        <div class="header__account">
            <div class="header__account-info">
                <?php
                if (isset($_SESSION['username'])) {
                ?>
                    <i class="fa fa-user fa-lg"></i>
                    <a href="<?php echo $link_prefix; ?>profile.php" title="Xem hồ sơ"><span><?php echo $_SESSION['username'] ?></span></a> &nbsp;
                    <span><i class="fa fa-sign-out"></i><a href="<?php echo $link_prefix; ?>user/logout.php"> Đăng xuất </a></span>
                <?php   } else {
                ?>
                    <i class="fa fa-user fa-lg"></i>
                    <a href="<?php echo $link_prefix; ?>user/login.php"> Đăng nhập </a> &nbsp;
                    <i class="fa fa-users fa-lg"></i>
                    <a href="<?php echo $link_prefix; ?>user/register.php"> Đăng ký </a>
                <?php
                }
                ?>
            </div>
        </div>

        <nav class="header__nav" role="navigation">
            <div class="header__nav-container">
                <div class="header__mobile-header">
                    <button type="button" class="header__mobile-toggle" data-toggle="collapse"
                        data-target="#bs-example-navbar-collapse-1"> <span class="header__screen-reader-only">Toggle navigation</span>
                        <span class="header__navbar-toggle-icon-bar"></span> <span class="header__navbar-toggle-icon-bar"></span> <span class="header__navbar-toggle-icon-bar"></span>
                    </button>
                </div>
                <div class="header__nav-collapse" id="bs-example-navbar-collapse-1">
                    <ul class="header__nav-list">
                        <li class="header__nav-item"><a href="<?php echo $link_prefix; ?>index.php" class="header__nav-link"> Trang Chủ </a>
                        </li>
                        <li class="header__nav-item"><a href="<?php echo $link_prefix; ?>introduceshop.php" class="header__nav-link"> Dịch Vụ </a>
                        </li>
                        <li class="header__nav-item header__nav-item--has-dropdown"> <a href="#" class="header__nav-link header__nav-link--dropdown" data-toggle="dropdown">Loại Phòng <b
                                    class="fa fa-caret-down"></b></a>
                            <ul class="header__dropdown-menu">
                                <li><a href="<?php echo $link_prefix; ?>deluxe.php"><i class="fa fa-caret-right"></i> Phòng cao cấp</a>
                                </li>
                                <li class="header__navbar-dropdown-divider"></li>
                                <li><a href="<?php echo $link_prefix; ?>standard.php"><i class="fa fa-caret-right"></i> Phòng tiêu chuẩn</a>
                                </li>
                                <li class="header__navbar-dropdown-divider"></li>
                                <li><a href="<?php echo $link_prefix; ?>all_rooms.php"><i class="fa fa-caret-right"></i> Tất cả phòng</a>
                                </li>
                            </ul>
                        </li>
                        <li class="header__nav-item"><a href="<?php echo $link_prefix; ?>contact.php" class="header__nav-link"> Liên hệ </a>
                        </li>
                    </ul>
                    <div class="header__actions">
                        <!-- Bộ lọc giá -->
                        <div class="header__filter">
                            <button class="header__filter-toggle" title="Lọc giá"><i class="fa fa-filter"></i></button>
                            <div class="header__filter-popup">
                                <div class="header__filter-group">
                                    <span class="header__filter-title">Ngày lưu trú</span>
                                    <form action="<?php echo $link_prefix; ?>search_room.php" method="GET" class="header__filter-form">
                                        <div class="header__form-group">
                                            <label class="header__form-label">Nhận phòng</label>
                                            <input type="date" name="checkin" id="filter_checkin" class="header__form-input" required>
                                        </div>
                                        <div class="header__form-group">
                                            <label class="header__form-label">Trả phòng</label>
                                            <input type="date" name="checkout" id="filter_checkout" class="header__form-input" required>
                                        </div>
                                        <button type="submit" class="header__filter-submit">Tìm phòng</button>
                                    </form>
                                </div>
                                <div class="header__filter-divider"></div>
                                <div class="header__filter-group">
                                    <span class="header__filter-title">Khoảng giá</span>
                                    <a href="<?php echo $link_prefix; ?>search.php?price_range=1" class="header__filter-link">Dưới 500.000đ</a>
                                    <a href="<?php echo $link_prefix; ?>search.php?price_range=2" class="header__filter-link">500.000đ - 1.000.000đ</a>
                                    <a href="<?php echo $link_prefix; ?>search.php?price_range=3" class="header__filter-link">1.000.000đ - 2.000.000đ</a>
                                    <a href="<?php echo $link_prefix; ?>search.php?price_range=4" class="header__filter-link">Trên 2.000.000đ</a>
                                </div>
                            </div>
                        </div>
                        <form role="search" action="<?php echo $link_prefix; ?>search.php" method="POST" class="header__search-form">
                            <div class="header__search">
                                <input type="text" maxlength="50" name="search" id="searchs" class="header__search-input"
                                    placeholder="Tìm kiếm phòng..." style="font-size: 14px;">
                                <button class="header__search-btn" type="submit"><span
                                        class="fa fa-search"></span></button>
                            </div>
                            <div class="header__cart">
                                <a class="header__cart-link" href="<?php echo $link_prefix; ?>cart.php" title="Danh sách đặt phòng">
                                    <button type="button" class="header__cart-btn">
                                        <span class="fa fa-suitcase"></span>&nbsp;
                                        <span id="cart-total">
                                            <?php
                                            if (isset($_SESSION['cart'])) {
                                                $cart = $_SESSION['cart'];
                                                $sl = count($_SESSION['cart']);
                                                echo $sl;
                                            } else {
                                                echo "0";
                                            }
                                            ?>
                                        </span> phòng
                                    </button>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    </div>
    <script>
        // Script nhỏ để chặn chọn ngày quá khứ
        document.addEventListener("DOMContentLoaded", function() {
            var today = new Date().toISOString().split('T')[0];
            var checkin = document.getElementById("filter_checkin");
            var checkout = document.getElementById("filter_checkout");
            
            if(checkin) checkin.setAttribute('min', today);
            if(checkout) checkout.setAttribute('min', today);
            
            // Tự động cập nhật min của checkout khi checkin thay đổi
            if(checkin && checkout) {
                checkin.addEventListener('change', function() {
                    checkout.setAttribute('min', this.value);
                });
            }
        });
    </script>
</header>