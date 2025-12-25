<!-- Slider main container -->
<div class="hotel-slider swiper wow fadeIn">
    <!-- Additional required wrapper -->
    <div class="swiper-wrapper">
        <!-- Slides -->
        <?php
        require_once("connect.php");
        $sql = "SELECT image FROM slides";
        $result = mysqli_query($conn, $sql);
        while ($kq = mysqli_fetch_assoc($result)) {
        ?>
            <div class="swiper-slide hotel-slider__item">
                <img class="hotel-slider__image" src="<?php echo "../../" . $kq['image']; ?>" alt="Banner Image">
            </div>
        <?php } ?>
    </div>
    <!-- If we need pagination -->
    <div class="swiper-pagination"></div>
</div>