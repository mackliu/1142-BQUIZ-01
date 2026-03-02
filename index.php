<?php include_once "api/db.php";?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>職業訓練場介紹網站</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="./css/css.css" rel="stylesheet" type="text/css">
    <script src="./js/jquery-3.4.1.js"></script>
    <script src="./js/js.js"></script>
    <style>
        body {
            background-color: #f0f2f5;
            font-family: "Microsoft JhengHei", Arial, sans-serif;
        }
        .banner-wrapper {
            background-color: #fff;
            border-bottom: 4px solid #0056b3;
            overflow: hidden;
        }
        .banner-img {
            width: 100%;
            max-height: 250px;
            object-fit: contain; /* Ensure full image is visible */
            display: block;
        }
        .navbar-custom {
            background-color: #0056b3;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-custom .nav-link {
            color: rgba(255,255,255,0.9);
            font-weight: 500;
            padding: 1rem 1.25rem;
            transition: 0.3s;
        }
        .navbar-custom .nav-link:hover {
            color: #fff;
            background-color: rgba(255,255,255,0.1);
        }
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .sidebar-title {
            background-color: #0056b3;
            color: white;
            padding: 12px;
            border-radius: 8px 8px 0 0;
            font-weight: bold;
            font-size: 1.1rem;
        }
        .footer {
            background-color: #212529;
            color: #adb5bd;
            padding: 40px 0;
            margin-top: 50px;
        }
        #alt {
            position: absolute;
            width: 350px;
            min-height: 100px;
            word-break: break-all;
            text-align: justify;
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
            z-index: 1050;
            display: none;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .image-btn {
            background: none;
            border: none;
            color: #6c757d;
            font-size: 1.5rem;
            transition: 0.3s;
        }
        .image-btn:hover:not(:disabled) {
            color: #0056b3;
            transform: scale(1.2);
        }
        .image-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }
    </style>
</head>

<body>
    <!-- Bootstrap Modal Container -->
    <div class="modal fade" id="bootstrapModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalContent"></div>
        </div>
    </div>

    <!-- Top Navigation (Sticky) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house-door"></i> 首頁</a>
                    </li>
                    <?php
                    $mains = $Menu->all(['main_id' => 0, 'sh' => 1]);
                    foreach ($mains as $main) {
                        $subs = $Menu->all(['main_id' => $main['id']]);
                        if (count($subs) > 0) {
                            echo "<li class='nav-item dropdown'>";
                            echo "<a class='nav-link dropdown-toggle' href='{$main['href']}' data-bs-toggle='dropdown'>{$main['text']}</a>";
                            echo "<ul class='dropdown-menu animate slideIn'>";
                            foreach ($subs as $sub) {
                                echo "<li><a class='dropdown-item' href='{$sub['href']}'>{$sub['text']}</a></li>";
                            }
                            echo "</ul></li>";
                        } else {
                            echo "<li class='nav-item'><a class='nav-link' href='{$main['href']}'>{$main['text']}</a></li>";
                        }
                    }
                    ?>
                </ul>
                <div class="d-flex align-items-center">
                    <?php if (isset($_SESSION['admin'])): ?>
                        <button class="btn btn-outline-light btn-sm px-3" onclick="lo('back.php')">進入管理控制台</button>
                    <?php else: ?>
                        <button class="btn btn-warning btn-sm px-4 fw-bold shadow-sm" onclick="lo('?do=login')">管理者登入</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header Banner (Below Navigation) -->
    <?php $title = $Title->find(['sh' => 1]); ?>
    <div class="banner-wrapper shadow-sm mb-4">
        <div class="container p-0 text-center">
            <a title="<?= $title['text']; ?>" href="index.php">
                <img src="upload/<?= $title['img']; ?>" alt="<?= $title['text']; ?>" class="banner-img">
            </a>
        </div>
    </div>

    <div class="container shadow-sm bg-white min-vh-100 pb-5 pt-4 rounded-3">
        <div class="row px-lg-4">
            <!-- Center Content -->
            <main class="col-lg-9 col-md-8 mb-4 border-end">
                <?php
                $do = $_GET['do'] ?? "main";
                $file = "./front/" . $do . ".php";
                if (file_exists($file)) {
                    include $file;
                } else {
                    include "./front/main.php";
                }
                ?>
            </main>

            <!-- Right Sidebar -->
            <aside class="col-lg-3 col-md-4 mb-4">
                <div class="card border-0 shadow-sm mb-4 bg-primary text-white">
                    <div class="card-body text-center py-4">
                        <h6 class="card-title opacity-75 mb-2">參訪總人數</h6>
                        <p class="h2 fw-bold mb-0"><?php echo $Total->find(1)['total']; ?></p>
                    </div>
                </div>

                <div class="sidebar-title shadow-sm"><i class="bi bi-images me-2"></i>場域映象</div>
                <div class="border border-top-0 rounded-bottom p-3 text-center bg-light shadow-sm">
                    <button class="image-btn mb-2" id="up-btn" onclick="pp(1)">
                        <i class="bi bi-arrow-up-circle-fill"></i>
                    </button>

                    <div id="image-scroller" style="min-height: 400px;">
                        <?php
                        $images = $Image->all(['sh' => 1]);
                        foreach ($images as $key => $img) {
                            echo "<div class='im mb-3' id='ssaa{$key}' style='display:none;'>";
                            echo "<img src='upload/{$img['img']}' class='img-thumbnail shadow-sm p-1' style='width:100%; aspect-ratio: 4/3; object-fit: cover;'>";
                            echo "</div>";
                        }
                        ?>
                    </div>

                    <button class="image-btn mt-2" id="dn-btn" onclick="pp(2)">
                        <i class="bi bi-arrow-down-circle-fill"></i>
                    </button>
                </div>
            </aside>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <div class="mb-3">
                <a href="#" class="text-white mx-2 fs-4"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-white mx-2 fs-4"><i class="bi bi-line"></i></a>
                <a href="#" class="text-white mx-2 fs-4"><i class="bi bi-envelope"></i></a>
            </div>
            <p class="mb-0 fs-6">
                <?php echo $Bottom->find(1)['bottom']; ?>
            </p>
        </div>
    </footer>

    <div id="alt"></div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        var nowpage = 0,
            num = <?= count($images) ?>;

        function pp(x) {
            if (x == 1 && nowpage > 0) {
                nowpage--;
            }
            if (x == 2 && nowpage < num - 3) {
                nowpage++;
            }

            // Update button states
            $("#up-btn").prop("disabled", nowpage === 0);
            $("#dn-btn").prop("disabled", nowpage >= num - 3 || num <= 3);

            $(".im").hide();
            for (let s = 0; s < 3; s++) {
                let t = s + nowpage;
                if(t < num) {
                    $("#ssaa" + t).fadeIn(400);
                }
            }
        }

        // Initialize the scroller
        $(document).ready(function(){
            pp(0); 
        });

        // Tooltip logic
        $(document).on("mouseover", ".sswww", function() {
            const content = $(this).children(".all").html();
            if(content) {
                $("#alt").html(content).css({
                    "top": $(this).offset().top - 50,
                    "left": $(this).offset().left + 100
                }).stop().fadeIn(200);
            }
        }).on("mouseout", ".sswww", function() {
            $("#alt").stop().fadeOut(100);
        });
    </script>
</body>

</html>