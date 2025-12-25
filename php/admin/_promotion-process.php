<?php
session_start();
require_once('../model/connect.php');

if (isset($_POST['save_promo'])) {
    $code = $_POST['code'];
    $percent = $_POST['percent'];
    $end_date = $_POST['end_date'];
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $id = $_POST['id'];
        $sql = "UPDATE promotions SET contents=?, discount_percent=?, end_date=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sisi", $code, $percent, $end_date, $id);
    } else {
        // Insert
        $sql = "INSERT INTO promotions (contents, discount_percent, end_date) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sis", $code, $percent, $end_date);
    }
    mysqli_stmt_execute($stmt);
    header("Location: promotions.php");
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM promotions WHERE id=$id");
    header("Location: promotions.php");
}
?>