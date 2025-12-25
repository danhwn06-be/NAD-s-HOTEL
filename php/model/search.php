-- Active: 1758338882349@@127.0.0.1@3306@mylishop
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('connect.php');

// Khởi tạo các biến
$searchKeyword = '';
$resultSearch = null;
$totalnumber = 0;
$message = '';

// Xử lý tìm kiếm
if (isset($_POST['search']) && !empty(trim($_POST['search']))) {
    $searchKeyword = trim($_POST['search']);
    $searchParam = "%" . $searchKeyword . "%";

    // Sử dụng Prepared Statement để chống SQL Injection
    $sql = "SELECT id, image_url, name, base_price FROM room_types WHERE name LIKE ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $searchParam);
    mysqli_stmt_execute($stmt);
    $resultSearch = mysqli_stmt_get_result($stmt);

    if ($resultSearch) {
        $totalnumber = mysqli_num_rows($resultSearch);
    }
} elseif (isset($_GET['price_range'])) {
    // Xử lý lọc theo giá
    $range = $_GET['price_range'];
    $where = "";
    $title = "";
    
    switch ($range) {
        case 1: $where = "base_price < 500000"; $title = "Dưới 500.000đ"; break;
        case 2: $where = "base_price BETWEEN 500000 AND 1000000"; $title = "500.000đ - 1.000.000đ"; break;
        case 3: $where = "base_price BETWEEN 1000000 AND 2000000"; $title = "1.000.000đ - 2.000.000đ"; break;
        case 4: $where = "base_price > 2000000"; $title = "Trên 2.000.000đ"; break;
        default: $where = "1=1"; $title = "Tất cả mức giá"; break;
    }

    $sql = "SELECT id, image_url, name, base_price FROM room_types WHERE " . $where;
    $resultSearch = mysqli_query($conn, $sql);
    if ($resultSearch) {
        $totalnumber = mysqli_num_rows($resultSearch);
    }
    $searchKeyword = $title;
} else {
    $message = "Vui lòng nhập từ khóa tìm kiếm.";
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Kết quả tìm kiếm cho "<?php echo htmlspecialchars($searchKeyword); ?>"</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../images/icon-logo.gif">
    <link rel="stylesheet" type="text/css" href="../../css/model.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script type="text/javascript" src="../../js/model.js"></script>
</head>

<body>
    <!-- Header -->
    <?php include("header.php"); ?>
    <!-- /header -->

    <main class="main-content">
        <div class="container">
            <div class="room-showcase">
                <div class="room-showcase__section">
                    <div class="room-showcase__header">
                        <h3 class="room-showcase__title">Kết Quả Tìm Kiếm</h3>
                    </div>
                    <div class="room-showcase__grid">
                        <?php
                        if ($totalnumber > 0) {
                            while ($kq = mysqli_fetch_assoc($resultSearch)) {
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
                            <?php
                            }
                        } else {
                            // Hiển thị thông báo nếu không tìm thấy sản phẩm hoặc chưa tìm kiếm
                            echo "<div style='text-align: center; width: 100%; padding: 50px 0;'>" . htmlspecialchars($message) . "</div>";
                            if ($totalnumber == 0 && !empty($searchKeyword)) {
                                echo "<div style='text-align: center; width: 100%;'>Không tìm thấy sản phẩm nào phù hợp.</div>";
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- footer -->
    <div class="container">
        <?php include("footer.php"); ?>
    </div>
    <!-- /footer -->

</body>

</html>