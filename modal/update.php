<?php
switch ($_GET['table']) {
    case "title":
        $titleText = "標題區圖片";
        $headerText = "更新網站標題圖片";
        break;
    case "image":
        $titleText = "場域映像圖片";
        $headerText = "更換場域映像圖片";
        break;
    case "mvim":
        $titleText = "場域輪播圖片";
        $headerText = "更換輪播圖片";
        break;
    default:
        $titleText = "上傳圖片";
        $headerText = "更新內容";
}
?>
<div class="modal-header bg-info text-white">
    <h5 class="modal-title fw-bold"><?= $headerText; ?></h5>
    <button type="button" class="btn-close btn-close-white" onclick="cl('#cover')"></button>
</div>
<form action="./api/update.php?table=<?= $_GET['table']; ?>" method="post" enctype="multipart/form-data">
    <div class="modal-body p-4">
        <div class="mb-4">
            <label class="form-label text-secondary fw-bold">選擇新的<?= $titleText; ?></label>
            <div class="input-group">
                <input type="file" name="img" class="form-control" id="updateImg" required>
            </div>
            <div class="form-text mt-2">更新後將立即套用至系統前台。</div>
        </div>
        <input type="hidden" name="id" value="<?= $_GET['id']; ?>">
    </div>
    <div class="modal-footer bg-light border-top-0">
        <button type="reset" class="btn btn-outline-secondary px-4">重置</button>
        <button type="submit" class="btn btn-info px-5 text-white shadow-sm">更新確定</button>
    </div>
</form>
