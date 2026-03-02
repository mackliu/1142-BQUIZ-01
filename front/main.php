<div class="main-content-area">
    <!-- Hero Carousel -->
    <div id="heroCarousel" class="carousel slide shadow mb-4 rounded overflow-hidden" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php
            $mvims = $Mvim->all(['sh' => 1]);
            foreach ($mvims as $key => $mv) {
                $active = ($key == 0) ? 'active' : '';
                echo "<div class='carousel-item $active'>";
                echo "<img src='upload/{$mv['img']}' class='d-block w-100' style='height: 350px; object-fit: cover;' alt='設施展示'>";
                echo "</div>";
            }
            ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Announcement/Marquee -->
    <div class="alert alert-primary py-2 mb-4 d-flex align-items-center shadow-sm">
        <span class="badge bg-danger me-2">重要公告</span>
        <marquee scrolldelay="120" direction="left" class="flex-grow-1">
            <?php
            $ads = $Ad->all(['sh' => 1]);
            foreach ($ads as $ad) {
                echo $ad['text'] . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
            }
            ?>
        </marquee>
    </div>

    <!-- News Section -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-primary fw-bold">最新招生與訓練資訊</h5>
            <?php
            if ($News->count(['sh' => 1]) > 5) {
                echo "<a href='?do=news' class='btn btn-sm btn-outline-primary'>更多資訊...</a>";
            }
            ?>
        </div>
        <div class="card-body p-0">
            <ul class="list-group list-group-flush">
                <?php
                $news = $News->all(['sh' => 1], " limit 5");
                foreach ($news as $n) {
                    echo "<li class='list-group-item list-group-item-action sswww border-0 py-3'>";
                    echo "<div class='d-flex align-items-center'>";
                    echo "<span class='badge bg-light text-dark me-3 border'>" . date("Y-m-d") . "</span>";
                    echo "<span class='text-truncate'>" . mb_substr($n['text'], 0, 40) . "...</span>";
                    echo "</div>";
                    echo "<div class='all' style='display:none;'>{$n['text']}</div>";
                    echo "</li>";
                }
                ?>
            </ul>
        </div>
    </div>
</div>

<style>
    .sswww {
        cursor: pointer;
        transition: transform 0.2s;
    }
    .sswww:hover {
        transform: translateX(10px);
        background-color: #f8f9fa;
    }
</style>