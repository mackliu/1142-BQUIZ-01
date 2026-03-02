<div class="row justify-content-center pt-5">
    <div class="col-md-10 col-lg-8">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white text-center py-3">
                <h4 class="mb-0 fw-bold">管理員登入</h4>
            </div>
            <div class="card-body p-5">
                <form method="post" action="./api/login.php">
                    <div class="mb-4">
                        <label for="acc" class="form-label text-secondary fw-bold">帳號</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                            <input name="acc" id="acc" class="form-control form-control-lg border-start-0 ps-0" 
                                   placeholder="請輸入帳號" autofocus="" type="text" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="pw" class="form-label text-secondary fw-bold">密碼</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
                            <input name="pw" id="pw" class="form-control form-control-lg border-start-0 ps-0" 
                                   placeholder="請輸入密碼" type="password" required>
                        </div>
                    </div>
                    <div class="d-grid gap-2 mt-5">
                        <button class="btn btn-primary btn-lg shadow-sm" type="submit">登入系統</button>
                        <button class="btn btn-outline-secondary btn-lg shadow-sm" type="reset">重置資訊</button>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light text-center py-3">
                <small class="text-muted">職業訓練場管理系統 &copy; 2026</small>
            </div>
        </div>
    </div>
</div>
