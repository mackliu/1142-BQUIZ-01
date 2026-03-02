<div class="card-header bg-white py-3">
    <h5 class="mb-0 text-primary fw-bold">最新消息管理</h5>
</div>
<div class="card-body p-4">
    <form method="post" action="./api/edit.php?table=<?= $do; ?>">
        <div class="table-responsive">
            <table class="table table-hover align-middle shadow-sm rounded overflow-hidden">
                <thead class="table-primary text-center">
                    <tr>
                        <th width="80%">最新消息資料</th>
                        <th width="10%">顯示</th>
                        <th width="10%">刪除</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php
                    $total = $News->count();
                    $div = 5;
                    $pages = ceil($total / $div);
                    $now = $_GET['p'] ?? 1;
                    $start = ($now - 1) * $div;
                    $rows = $News->all(" limit $start,$div");
                    foreach ($rows as $row):
                    ?>
                        <tr>
                            <td>
                                <textarea name="text[<?= $row['id']; ?>]" class="form-control" rows="3"><?= $row['text']; ?></textarea>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input class="form-check-input" type="checkbox" name="sh[]" value="<?= $row['id']; ?>" <?= ($row['sh'] == 1) ? "checked" : ""; ?>>
                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input class="form-check-input" type="checkbox" name="del[]" value="<?= $row['id']; ?>">
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <nav aria-label="News administration pagination" class="my-4">
            <ul class="pagination justify-content-center">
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

        <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-primary"
                onclick="op('#cover','#cvr','./modal/<?= $do; ?>.php?table=<?= $do; ?>')">
                <i class="bi bi-plus-lg"></i> 新增最新消息
            </button>
            <div>
                <button type="submit" class="btn btn-success me-2 px-4">修改確定</button>
                <button type="reset" class="btn btn-outline-secondary px-4">重置</button>
            </div>
        </div>
    </form>
</div>
