# 專案指南 - 校園社群資訊系統 (Campus Information System)

本專案是一個基於 PHP 的動態網站，採用模組化架構，區分為前台、後台以及統一的 API 處理層。

## 1. 核心架構 (Core Architecture)

本專案採用「單一入口、動態路由」的設計模式。

### 1.1 動態路由 (Dynamic Routing)
- **前台 (`index.php`)**: 透過 `?do=module` 參數動態載入 `front/` 目錄下的 PHP 檔案。
- **後台 (`back.php`)**: 透過 `?do=module` 參數動態載入 `back/` 目錄下的 PHP 檔案。若未指定 `do` 參數，後台預設載入 `back/title.php`（網站標題管理）。

### 1.2 資料庫抽象層 (Database Abstraction Layer - `api/db.php`)
專案中定義了一個 `DB` 類別，封裝了常用的 CRUD 操作。
- **全局實例**: 針對每個資料表，系統已預先初始化對應的全局物件（如 `$Title`, `$News`, `$Admin` 等）。
- **主要方法**:
  - `all(...$arg)`: 查詢多筆資料。
  - `find($id)`: 查詢單筆資料。
  - `save($array)`: 根據是否有 `id` 自動判斷 `insert` 或 `update`。
  - `del($id)`: 刪除資料。
  - `count(...$arg)`: 計算筆數。

### 1.3 統一 API 處理 (`api/`)
- `edit.php`: 處理大量資料的批次更新或刪除（如 `back/` 中的表格提交）。
- `update.php`: 處理單筆記錄的更新與檔案上傳（如「更新圖片」功能）。
- `insert.php`: 處理新資料的插入。
- `login.php`/`logout.php`: 處理管理者登入與登出。

## 2. 目錄結構與開發規範 (Conventions)

### 2.1 目錄說明
- `front/`: 前台各功能頁面的 PHP 實作。
- `back/`: 後台各功能管理介面的 PHP 實作。
- `api/`: 處理資料交互與邏輯的 PHP 腳本。
- `modal/`: 後台新增/編輯功能所使用的彈窗（Modal）內容。
- `upload/`: 存放使用者上傳的圖片與媒體檔案。
- `css/`, `js/`: 存放全域樣式與 JavaScript 指令碼。

### 2.2 開發慣例
- **變數命名**: 資料表對應的物件變數首字母大寫（例：`$News`）。
- **資料互動**: 儘量使用 `api/db.php` 中預定義的物件進行資料庫操作。
- **彈窗控制**: 使用 `js/js.js` 中的 `op(type, modal, id)` 函數開啟對應的 Modal。

## 3. 視覺與功能強化策略 (Enhancement Strategy)

### 3.1 視覺美化 (Visual Enhancement)
- **CSS 現代化**: 目前樣式較為傳統，建議導入 Flexbox 或 CSS Grid 重新佈局。
- **元件化**: 將重複的 UI 元素（如按鈕、表格、導覽列）定義為統一的 CSS 類別。
- **動畫效果**: 增加簡單的 Transition 與 Hover 效果提升使用者體驗。

### 3.2 功能強化 (Functional Enhancement)
- **驗證機制**: 強化 API 層的輸入驗證（Validation），防止 SQL Injection (雖然已使用 PDO，但仍需注意邏輯安全)。
- **搜尋功能**: 目前部分列表缺乏分頁與搜尋，建議在 `$News` 與 `$Image` 等資料量較大的模組加入此功能。
- **安全性**: 加強後台存取權限檢查（目前僅依賴簡單的 Session）。

## 4. 常用指令與連結
- **前台主頁**: `index.php`
- **管理者登入**: `index.php?do=login`
- **後台管理**: `back.php` (需先登入)
- **資料庫定義**: `db01.sql` (初始 Schema)
