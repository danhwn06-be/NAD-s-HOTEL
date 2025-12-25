<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Bắt đầu session
}
require_once('connect.php');

// Chuyển hướng nếu không phải là phương thức POST hoặc giỏ hàng trống
if ($_SERVER['REQUEST_METHOD'] != 'POST' || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

// Kiểm tra xem đã có ngày đặt phòng chưa
if (!isset($_SESSION['booking_dates'])) {
    header("Location: cart.php"); // Quay lại chọn ngày nếu thiếu
    exit();
}

// Bắt đầu một transaction để đảm bảo toàn vẹn dữ liệu
mysqli_begin_transaction($conn);

try {
    // 1. Lấy thông tin từ form và session
    $user_id = $_SESSION['id-user'];
    
    // Lấy ngày check-in, check-out và tính số đêm
    $checkin = $_SESSION['booking_dates']['checkin'];
    $checkout = $_SESSION['booking_dates']['checkout'];
    $datediff = strtotime($checkout) - strtotime($checkin);
    $nights = max(1, round($datediff / (60 * 60 * 24)));

    // Lấy thông tin người nhận hàng từ form POST
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $note = $_POST['note'];

    $total_money = 0;
    foreach ($_SESSION['cart'] as $product) {
        // CÔNG THỨC KHÁCH SẠN: Giá * Số lượng * Số đêm
        $total_money += $product['price'] * $product['quantity'] * $nights;
    }

    // Trừ đi số tiền giảm giá nếu có
    if (isset($_SESSION['promotion']['discount_amount'])) {
        $total_money -= $_SESSION['promotion']['discount_amount'];
    }

    // 2. Chèn vào bảng `bookings` (Thay vì orders)
    $sql_create_booking = "INSERT INTO bookings (user_id, check_in, check_out, total_price, status, created_at, fullname, email, phone, address, note) VALUES (?, ?, ?, ?, 0, NOW(), ?, ?, ?, ?, ?)";
    $stmt_booking = mysqli_prepare($conn, $sql_create_booking);
    mysqli_stmt_bind_param($stmt_booking, "issdsssss", $user_id, $checkin, $checkout, $total_money, $fullname, $email, $phone, $address, $note);
    
    if (!mysqli_stmt_execute($stmt_booking)) {
        throw new Exception("Lỗi khi tạo đơn đặt phòng: " . mysqli_stmt_error($stmt_booking));
    }    

    // 3. Lấy booking_id vừa tạo
    $booking_id = mysqli_insert_id($conn);

    // 4. Chuẩn bị câu lệnh chèn vào bảng `booking_details`
    $sql_insert_details = "INSERT INTO booking_details (booking_id, room_type_id, quantity, price) VALUES (?, ?, ?, ?)";
    $stmt_details = mysqli_prepare($conn, $sql_insert_details);

    // Lặp qua giỏ hàng và thực thi câu lệnh đã chuẩn bị
    foreach ($_SESSION['cart'] as $product_id => $product) {
        $quantity = $product['quantity'];
        $price = $product['price']; // Lưu giá gốc tại thời điểm đặt
        mysqli_stmt_bind_param($stmt_details, "iiid", $booking_id, $product_id, $quantity, $price);
        
        if (!mysqli_stmt_execute($stmt_details)) {
            throw new Exception("Lỗi khi lưu chi tiết phòng: " . mysqli_stmt_error($stmt_details));
        }
    }

    mysqli_commit($conn);

    // 6. Xóa giỏ hàng và chuyển hướng
    unset($_SESSION['cart']);
    unset($_SESSION['promotion']); // Xóa cả thông tin khuyến mãi
    // Không xóa booking_dates ngay để user có thể đặt tiếp nếu muốn, hoặc xóa tùy logic của bạn. Ở đây tôi giữ lại.

    // Đặt thông báo thành công và chuyển hướng về trang chủ
    $_SESSION['order_success_message'] = "Cảm ơn quý khách! Đơn đặt phòng #" . $booking_id . " đã được ghi nhận thành công. Chúng tôi sẽ liên hệ sớm để xác nhận.";
    header("Location: index.php");
    exit();
} catch (Exception $e) {
    // 7. Nếu có lỗi, rollback transaction
    mysqli_rollback($conn);
    header("Location: checkout.php?error=1"); // Chuyển về trang checkout với thông báo lỗi
    exit();
}
?>