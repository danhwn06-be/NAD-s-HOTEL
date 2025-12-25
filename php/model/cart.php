<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Bắt đầu session
}
require_once('connect.php');

// Kiểm tra xem người dùng đã đăng nhập chưa để xem giỏ hàng
if (!isset($_SESSION['username'])) {
    // Hiển thị alert và chuyển hướng bằng JavaScript
    echo "<script type='text/javascript'>";
    echo "alert('Vui lòng đăng nhập để xem giỏ hàng!');";
    echo "window.location.href = 'user/login.php';";
    echo "</script>";
    exit();
}

// Khởi tạo ngày mặc định nếu chưa có trong session
if (!isset($_SESSION['booking_dates'])) {
    $_SESSION['booking_dates'] = [
        'checkin' => date('Y-m-d'),
        'checkout' => date('Y-m-d', strtotime('+1 day'))
    ];
}

// Xử lý cập nhật giỏ hàng (Số lượng & Ngày tháng)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Cập nhật ngày tháng
    if (isset($_POST['checkin']) && isset($_POST['checkout'])) {
        $_SESSION['booking_dates']['checkin'] = $_POST['checkin'];
        $_SESSION['booking_dates']['checkout'] = $_POST['checkout'];
    }

    // 2. Cập nhật số lượng phòng
    if (isset($_POST['quantity']) && is_array($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $id => $qty) {
            $qty = (int)$qty;
            if ($qty > 0 && isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity'] = $qty;
            }
        }
    }

    // 3. Nếu người dùng nhấn nút "Tiến hành đặt" (name="proceed_checkout")
    if (isset($_POST['proceed_checkout'])) {
        // Kiểm tra ngày hợp lệ (Check-out phải sau Check-in)
        if (strtotime($_SESSION['booking_dates']['checkout']) <= strtotime($_SESSION['booking_dates']['checkin'])) {
            echo "<script>alert('Ngày trả phòng phải sau ngày nhận phòng!'); window.location.href='cart.php';</script>";
            exit();
        }
        header("Location: checkout.php");
        exit();
    }
    // Chuyển hướng để tránh gửi lại form khi tải lại trang
    header("Location: cart.php");
    exit();
}

// Hiển thị thông báo thêm vào giỏ hàng (nếu có)
if (isset($_SESSION['add_to_cart_message'])) {
    echo "<script type='text/javascript'>alert('" . htmlspecialchars($_SESSION['add_to_cart_message'], ENT_QUOTES) . "');</script>";
    unset($_SESSION['add_to_cart_message']);
}

// Tính toán số đêm
$checkin_date = strtotime($_SESSION['booking_dates']['checkin']);
$checkout_date = strtotime($_SESSION['booking_dates']['checkout']);
$datediff = $checkout_date - $checkin_date;
$nights = max(1, round($datediff / (60 * 60 * 24))); // Tối thiểu là 1 đêm
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Chi tiết đặt phòng - NAD's HOTEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../css/model.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script type="text/javascript" src="../../js/model.js"></script>
</head>

<body>
    <?php include("header.php"); ?>

    <main class="main-content">
        <div class="container">
            <!-- Cập nhật class CSS theo model.css mới -->
            <div class="booking-cart">
                <h1 class="booking-cart__title">Chi Tiết Đặt Phòng</h1>
                <?php if (!empty($_SESSION['cart'])) : ?>
                    <form action="cart.php" method="POST">
                        
                        <!-- Khu vực chọn ngày -->
                        <div style="background: #f9f9f9; padding: 20px; margin-bottom: 20px; border-radius: 4px; border: 1px solid #eee;">
                            <div style="display: flex; gap: 20px; flex-wrap: wrap; align-items: flex-end;">
                                <div style="flex: 1;">
                                    <label style="font-weight: bold; display: block; margin-bottom: 5px;">Ngày nhận phòng:</label>
                                    <input type="date" name="checkin" value="<?php echo $_SESSION['booking_dates']['checkin']; ?>" class="booking-cart__input" style="width: 100%; text-align: left;" required>
                                </div>
                                <div style="flex: 1;">
                                    <label style="font-weight: bold; display: block; margin-bottom: 5px;">Ngày trả phòng:</label>
                                    <input type="date" name="checkout" value="<?php echo $_SESSION['booking_dates']['checkout']; ?>" class="booking-cart__input" style="width: 100%; text-align: left;" required>
                                </div>
                                <div style="padding-bottom: 10px; font-weight: bold; color: #e84393;">
                                    Tổng thời gian: <?php echo $nights; ?> đêm
                                </div>
                            </div>
                        </div>

                        <table class="booking-cart__table">
                            <thead>
                                <tr>
                                    <th>Ảnh</th>
                                    <th>Loại phòng</th>
                                    <th>Chi tiết giá</th>
                                    <th>Thành tiền</th>
                                    <th>Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stt = 1;
                                $total_price = 0;
                                foreach ($_SESSION['cart'] as $id => $product) :
                                    // Công thức: Giá * Số lượng phòng * Số đêm
                                    $subtotal = $product['price'] * $product['quantity'] * $nights;
                                    $total_price += $subtotal;
                                ?>
                                    <tr>
                                        <td><img class="booking-cart__image" src="<?php echo "../../" . $product['image']; ?>" alt="<?php echo $product['name']; ?>"></td>
                                        <td>
                                            <strong><?php echo $product['name']; ?></strong>
                                        </td>
                                        <td style="text-align: left; padding-left: 20px;">
                                            Đơn giá: <?php echo number_format($product['price']); ?> đ/đêm<br>
                                            Số lượng: <input type="number" name="quantity[<?php echo $id; ?>]" value="<?php echo $product['quantity']; ?>" min="1" class="booking-cart__input" style="width: 50px; display: inline-block;"> phòng<br>
                                            Thời gian: <?php echo $nights; ?> đêm
                                        </td>
                                        <td><?php echo number_format($subtotal); ?> đ</td>
                                        <td>
                                            <a href="_cart.php?action=remove&remove_id=<?php echo $id; ?>" class="booking-cart__remove" onclick="return confirm('Bạn có chắc muốn xóa phòng này?');">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <div class="booking-cart__summary">
                            <div class="booking-cart__total">
                                <strong>Tổng cộng: <?php echo number_format($total_price); ?> đ</strong>
                            </div>
                            <div class="booking-cart__actions">
                                <a href="index.php" class="booking-cart__button booking-cart__button--continue">Chọn thêm phòng</a>
                                <button type="submit" name="update_cart_action" class="booking-cart__button booking-cart__button--update">Cập nhật</button>
                                <button type="submit" name="proceed_checkout" class="booking-cart__button booking-cart__button--checkout">Tiến hành đặt</button>
                            </div>
                        </div>
                    </form>
                <?php else : ?>
                    <div class="booking-cart__empty">
                        <p>Bạn chưa chọn phòng nào.</p>
                        <a href="index.php" class="booking-cart__button booking-cart__button--continue">Xem danh sách phòng</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include("footer.php"); ?>
</body>


</html>