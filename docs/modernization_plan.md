# 職業訓練場介紹網站 - 現代化與美化計畫 (Modernization & Rebranding Plan)

本計畫旨在將現有的「校園社群資訊系統」專案轉型為現代化的「職業訓練場介紹網站」，並全面導入 Bootstrap 5 框架進行視覺美化。

## 1. 核心目標 (Core Objectives)
- **視覺美化**: 取代原有的傳統 CSS 樣式，採用 Bootstrap 5 進行響應式設計 (RWD)。
- **主題轉型**: 將內容主題從「校園資訊」轉向「職業訓練場」，包含課程介紹、設施展示、招生公告等。
- **使用者體驗 (UX)**: 優化導覽、按鈕與彈窗 (Modal) 的視覺回饋。

## 2. 視覺風格與調性 (Visual Identity)
- **主色調**: 專業藍 (#0056b3)、信任灰 (#6c757d) 與乾淨白 (#ffffff)。
- **字體**: 採用微軟正黑體 (Microsoft JhengHei) 或現代無襯線字體，確保清晰易讀。
- **元件**: 圓角按鈕、陰影卡片 (Shadow Cards) 與動態輪播 (Carousel)。

## 3. 功能模組主題映射 (Feature Mapping)

| 原功能模組 (Database Table) | 轉型後主題 (New Theme) | 視覺呈現建議 |
| :--- | :--- | :--- |
| **Title (網站標題)** | **訓練場識別與橫幅 (Banner)** | 頂部全寬橫幅，包含訓練場 Logo 與名稱。 |
| **Ad (動態文字廣告)** | **招生快訊/重要公告** | 使用 Bootstrap Alert 或 Ticker 顯示。 |
| **Mvim (動畫圖片)** | **設施與實作環境輪播 (Hero)** | 使用 Bootstrap Carousel 展示先進設備。 |
| **News (最新消息)** | **訓練公告與課程資訊** | 使用 Bootstrap Cards 或列表組展示。 |
| **Image (校園圖片)** | **訓練場域實景相簿** | 使用 Responsive Grid 展示高品質設施照片。 |
| **Menu (主選單)** | **職訓課程與服務選單** | 現代化下拉選單 (Dropdowns)。 |
| **Total/Bottom (統計與頁尾)** | **參訪人次與場區聯絡資訊** | 現代化頁尾設計，包含地址與聯絡電話。 |

## 4. 實作階段 (Implementation Phases)

### 第一階段：基礎設施與佈局重構
1.  **導入 Bootstrap 5**: 在 `index.php` 與 `back.php` 中引入 Bootstrap CDN 與自定義 `custom.css`。
2.  **全站佈局調整**: 使用 Bootstrap Container/Row/Col 重新分配 `index.php` 的主佈局（左導覽、右主區、頂部、底部的比例）。
3.  **導覽列與選單**: 將 `front/main.php` 的選單結構改為 Bootstrap List Group 或 Navbar。

### 第二階段：前台組件美化
1.  **Hero 輪播**: 將 `Mvim` 的顯示邏輯套用至 Bootstrap Carousel。
2.  **內容卡片化**: 將 `News` 列表改為具備日期標籤的卡片 (Cards)。
3.  **分頁與搜尋**: 為 `News` 模組加入 Bootstrap 分頁樣式。
4.  **圖片牆**: 使用 Bootstrap Modal + Grid 實現相簿瀏覽。

### 第三階段：後台管理介面現代化
1.  **Admin Dashboard**: 將 `back.php` 改為側邊欄導覽 (Sidebar Layout)。
2.  **表格美化**: 所有管理表格套用 `.table .table-hover`。
3.  **Modal 升級**: 使用 Bootstrap Native Modal 取代自定義的 `op()` 彈窗邏輯，提升跨瀏覽器穩定性。

### 第四階段：內容遷移與優化
1.  **資料更新**: 更新預設的 `db01.sql` 資料，填入職業訓練場相關的範例文字與圖片。
2.  **細節微調**: 加入微動畫 (Transitions) 與載入效果。

## 5. 建議與注意事項
- **保持 API 相容性**: 僅修改前端 HTML/CSS 結構，保留 `api/db.php` 與 `api/*.php` 的核心邏輯，確保資料操作不受影響。
- **RWD 測試**: 優先確保行動裝置的瀏覽體驗。
- **資產管理**: 將 Bootstrap 的 JS/CSS 下載至 `css/` 與 `js/` 目錄，以利離線環境或受限網路環境下的開發。
