<?php
session_start();
require_once('../model/connect.php');

if (!isset($_SESSION['admin_username'])) { header("Location: login.php"); exit(); }

$target_dir = "../../images/";

// Xử lý Slide (Thêm & Sửa)
if (isset($_POST['save_slide'])) {
    $link = $_POST['link'];
    $path = isset($_POST['current_image']) ? $_POST['current_image'] : '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $filename = uniqid('slide_', true) . '.' . pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $filename)) {
            $path = "images/" . $filename;
        }
    }

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = $_POST['id'];
        $sql = "UPDATE slides SET image=?, link=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssi", $path, $link, $id);
    } else {
        $sql = "INSERT INTO slides (image, link) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $path, $link);
    }
    mysqli_stmt_execute($stmt);
    header("Location: slides.php");
}

// Xử lý Banner (Thêm & Sửa)
if (isset($_POST['save_banner'])) {
    $name = $_POST['name'];
    $path = isset($_POST['current_image']) ? $_POST['current_image'] : '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $filename = uniqid('banner_', true) . '.' . pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $filename)) {
            $path = "images/" . $filename;
        }
    }

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = $_POST['id'];
        $sql = "UPDATE banners SET image=?, name=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssi", $path, $name, $id);
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO banners (image, name) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $path, $name);
    }
    mysqli_stmt_execute($stmt);
    header("Location: banners.php");
}

// Xử lý xóa
if (isset($_GET['delete_id']) && isset($_GET['type'])) {
    $id = (int)$_GET['delete_id'];
    $table = ($_GET['type'] == 'banner') ? 'banners' : 'slides';
    $redirect = ($_GET['type'] == 'banner') ? 'banners.php' : 'slides.php';

    // Xóa file ảnh
    $res = mysqli_query($conn, "SELECT image FROM $table WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        if (file_exists("../../" . $row['image'])) unlink("../../" . $row['image']);
    }

    // Xóa DB
    mysqli_query($conn, "DELETE FROM $table WHERE id=$id");
    header("Location: $redirect");
}
?>