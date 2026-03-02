<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom">
        <h5 class="mb-0 text-primary fw-bold">更多最新消息與公告</h5>
    </div>
    <div class="card-body p-0">
        <?php
        $total = $News->count(['sh' => 1]);
        $div = 5;
        $pages = ceil($total / $div);
        $now = $_GET['p'] ?? 1;
        $start = ($now - 1) * $div;
        $news = $News->all(['sh' => 1], " limit $start,$div");
        ?>
        <ul class="list-group list-group-flush">
            <?php
            foreach ($news as $key => $n) {
                $idx = $start + $key + 1;
                echo "<li class='list-group-item list-group-item-action sswww border-0 py-3 d-flex align-items-center'>";
                echo "<span class='badge bg-primary rounded-pill me-3'>$idx</span>";
                echo "<span class='text-truncate flex-grow-1'>" . mb_substr($n['text'], 0, 50) . "...</span>";
                echo "<div class='all' style='display:none;'>" . nl2br($n['text']) . "</div>";
                echo "</li>";
            }
            ?>
        </ul>
    </div>
    <div class="card-footer bg-white border-top py-3">
        <nav aria-label="News page navigation">
            <ul class="pagination justify-content-center mb-0">
                <?php
                $disabled = ($now <= 1) ? 'disabled' : '';
                $prev = $now - 1;
                echo "<li class='page-item $disabled'><a class='page-link' href='?do=$do&p=$prev'>&laquo;</a></li>";

                for ($i = 1; $i <= $pages; $i++) {
                    $active = ($i == $now) ? 'active' : '';
                    echo "<li class='page-item $active'><a class='page-link' href='?do=$do&p=$i'>$i</a></li>";
                }

                $disabled = ($now >= $pages) ? 'disabled' : '';
                $next = $now + 1;
                echo "<li class='page-item $disabled'><a class='page-link' href='?do=$do&p=$next'>&raquo;</a></li>";
                ?>
            </ul>
        </nav>
    </div>
</div>

<style>
    .sswww {
        cursor: pointer;
        transition: 0.2s;
    }
    .sswww:hover {
        background-color: #f8f9fa;
        color: #0056b3;
    }
</style>
