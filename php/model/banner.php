<div class="container">
    <div class="banner-grid">
        <div class="banner-grid__header">
            <h3 class="banner-grid__title">ƯU ĐÃI & SỰ KIỆN</h3>
        </div>
        <div class="banner-grid__items">
            <?php
            // Lấy dữ liệu banner từ database
            $sql_banner = "SELECT * FROM banners ORDER BY id DESC";
            $result_banner = mysqli_query($conn, $sql_banner);
            
            if ($result_banner && mysqli_num_rows($result_banner) > 0) {
                while ($row_banner = mysqli_fetch_assoc($result_banner)) {
            ?>
                <div class="banner-grid__item">
                    <img src="<?php echo "../../" . $row_banner['image']; ?>" alt="<?php echo htmlspecialchars($row_banner['name']); ?>" class="banner-grid__image">
                </div>
            <?php 
                }
            }
            ?>
        </div>
    </div>
</div>