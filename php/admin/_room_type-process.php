<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('../model/connect.php');

if (!isset($_SESSION['admin_username'])) { header("Location: login.php"); exit(); }

function handleImageUpload($currentImage = '') {
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) return $currentImage;
    
    $target_dir = "../../images/"; // Lưu vào thư mục images chung
    $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid('room_', true) . '.' . $imageFileType;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Không xóa ảnh cũ vì có thể dùng chung, hoặc xóa nếu muốn
        return 'images/' . $new_filename;
    }
    return false;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $base_price = $_POST['base_price'];
    $capacity = $_POST['capacity'];
    $size = $_POST['size'];
    $total_rooms = $_POST['total_rooms'];
    $description = $_POST['description'];

    if (isset($_POST['add'])) {
        $image_url = handleImageUpload();
        if ($image_url === false) {
            $_SESSION['form_error'] = "Lỗi upload ảnh"; header("Location: _room_type-form.php"); exit();
        }

        $sql = "INSERT INTO room_types (name, base_price, capacity, size, total_rooms, image_url, description) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sdiisss", $name, $base_price, $capacity, $size, $total_rooms, $image_url, $description);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Thêm phòng thành công!'];
        }
    } elseif (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $current_image = $_POST['current_image'];
        $image_url = handleImageUpload($current_image);
        
        if ($image_url === false && isset($_FILES['image']) && $_FILES['image']['error'] !== 4) {
             $_SESSION['form_error'] = "Lỗi upload ảnh"; header("Location: _room_type-form.php?id=$id"); exit();
        }

        $sql = "UPDATE room_types SET name=?, base_price=?, capacity=?, size=?, total_rooms=?, image_url=?, description=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sdiisssi", $name, $base_price, $capacity, $size, $total_rooms, $image_url, $description, $id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Cập nhật thành công!'];
        }
    }
    header("Location: room_types.php");
    exit();
}
header("Location: room_types.php");
?>