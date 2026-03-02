<div class="card-header bg-white py-3">
    <h5 class="mb-0 text-primary fw-bold">網站標題管理</h5>
</div>
<div class="card-body p-4">
    <form method="post" action="./api/edit.php?table=<?= $do; ?>">
        <div class="table-responsive">
            <table class="table table-hover align-middle shadow-sm rounded overflow-hidden">
                <thead class="table-primary text-center">
                    <tr>
                        <th width="40%">網站標題圖片</th>
                        <th width="30%">替代文字</th>
                        <th width="10%">顯示</th>
                        <th width="10%">刪除</th>
                        <th width="10%">操作</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php
                    $rows = $Title->all();
                    foreach ($rows as $row):
                    ?>
                        <tr>
                            <td>
                                <img src="./upload/<?= $row['img']; ?>" class="img-fluid rounded border shadow-sm" style="max-height: 50px;">
                            </td>
                            <td>
                                <input type="text" name='text[<?= $row['id']; ?>]' value="<?= $row['text']; ?>" class="form-control">
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input class="form-check-input" type="radio" name="sh" value="<?= $row['id']; ?>" <?= ($row['sh'] == 1) ? "checked" : ""; ?>>
                                </div>
                            </td>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input class="form-check-input" type="checkbox" name="del[]" value="<?= $row['id']; ?>">
                                </div>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-info w-100"
                                    onclick="op('#cover','#cvr','./modal/update.php?table=<?= $do; ?>&id=<?= $row['id']; ?>')">
                                    更新圖片
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-primary"
                onclick="op('#cover','#cvr','./modal/<?= $do; ?>.php?table=<?= $do; ?>')">
                <i class="bi bi-plus-lg"></i> 新增網站標題圖片
            </button>
            <div>
                <button type="submit" class="btn btn-success me-2 px-4">修改確定</button>
                <button type="reset" class="btn btn-outline-secondary px-4">重置</button>
            </div>
        </div>
    </form>
</div>
