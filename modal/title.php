<div class="modal-header bg-primary text-white">
    <h5 class="modal-title">新增網站標題圖片</h5>
    <button type="button" class="btn-close btn-close-white" onclick="cl('#cover')"></button>
</div>
<form action="./api/insert.php?table=<?= $_GET['table']; ?>" method="post" enctype="multipart/form-data">
    <div class="modal-body p-4">
        <div class="mb-4 text-center">
            <label class="form-label text-secondary fw-bold">選擇標題圖片</label>
            <div class="input-group">
                <input type="file" name="img" class="form-control" id="titleImage" required>
            </div>
            <div class="form-text mt-2 text-start">請選擇符合比例的橫幅圖片。</div>
        </div>
        <div class="mb-3">
            <label for="titleText" class="form-label text-secondary fw-bold">標題替代文字</label>
            <input type="text" name="text" id="titleText" class="form-control" placeholder="請輸入標題的說明文字..." required>
        </div>
    </div>
    <div class="modal-footer bg-light border-top-0">
        <button type="reset" class="btn btn-outline-secondary me-2 px-4">重置</button>
        <button type="submit" class="btn btn-primary px-5 shadow-sm">新增</button>
    </div>
</form>
