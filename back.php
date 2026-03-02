<?php include_once "./api/db.php";
if(!isset($_SESSION['admin'])){
    to("index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>後台管理系統 - 職業訓練場</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/css.css" rel="stylesheet" type="text/css">
    <script src="./js/jquery-3.4.1.js"></script>
    <script src="./js/js.js"></script>
    <style>
        body {
            background-color: #f1f3f5;
            font-family: "Microsoft JhengHei", Arial, sans-serif;
        }
        .sidebar {
            background-color: #343a40;
            min-height: 100vh;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #495057;
            color: white;
            border-left: 4px solid #0d6efd;
        }
        .main-content {
            padding: 30px;
        }
        .admin-header {
            background-color: white;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 10px;
        }
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border-radius: 10px;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
    </style>
</head>

<body>
    <!-- Bootstrap Modal -->
    <div class="modal fade" id="bootstrapModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalContent">
                <!-- Content loaded here -->
            </div>
        </div>
    </div>

    <!-- Original Hidden Modal Logic -->
    <div id="cover" style="display:none;">
        <div id="coverr">
            <a style="position:absolute; right:3px; top:4px; cursor:pointer; z-index:9999;" onclick="cl('#cover')">X</a>
            <div id="cvr" style="position:absolute; width:99%; height:100%; margin:auto; z-index:9898;"></div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar d-md-block collapse">
                <div class="px-4 mb-4">
                    <h5 class="fw-bold">管理控制台</h5>
                    <hr>
                </div>
                <?php
                $nav_items = [
                    'title' => '網站標題管理',
                    'ad' => '動態文字廣告',
                    'mvim' => '場域輪播管理',
                    'image' => '場域映象管理',
                    'total' => '進站人數管理',
                    'bottom' => '頁尾版權管理',
                    'news' => '最新消息管理',
                    'admin' => '管理者帳號',
                    'menu' => '選單管理'
                ];
                $current_do = $_GET['do'] ?? 'title';
                foreach ($nav_items as $do => $label) {
                    $active = ($current_do == $do) ? 'active' : '';
                    echo "<a href='?do=$do' class='$active'>$label</a>";
                }
                ?>
                <div class="mt-5 px-3">
                    <div class="alert alert-info py-2" style="font-size: 0.9rem;">
                        <i class="bi bi-people"></i> 進站總人數: <?php echo $Total->find(1)['total']; ?>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
                <div class="admin-header">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="back.php">後台首頁</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo $nav_items[$current_do] ?? '管理區'; ?></li>
                        </ol>
                    </nav>
                    <div>
                        <span class="me-3 text-secondary">管理者，您好</span>
                        <button class="btn btn-outline-danger btn-sm" onclick="location.href='./api/logout.php'">安全登出</button>
                    </div>
                </div>

                <div class="card p-4">
                    <?php 
                    $do = $_GET['do'] ?? "title";
                    $file = "./back/" . $do . ".php";
                    if (file_exists($file)) {
                        include $file;
                    } else {
                        include "./back/title.php";
                    }
                    ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>