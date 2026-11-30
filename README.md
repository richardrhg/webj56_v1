# 第 56 屆全國技能競賽網頁技術職類教學教材

本 repository 為臺灣全國技能競賽網頁技術（J17）職類的教學教材，由教練基於**第 56 屆分區技能競賽青少年組**試題建置，用於輔導學生準備區賽/全國賽。

## 📋 專案概述

### 競賽資訊
- **職類代號**：J17 網頁技術（青少年組）
- **屆別**：第 56 屆全國技能競賽
- **賽別**：分區技能競賽
- **主題**：FunTech 社群網站
- **考試時間**：4 小時
- **頁面尺寸**：1920 x 1080 pixels

### 試題涵蓋範圍
根據第 56 屆公開試題，本專案包含以下模組：

#### 模組 1：品牌設計
- FunTech LOGO 標誌設計
- 品牌形象規劃
- 配色與視覺設計

#### 模組 2：網站開發
本專案實作完整的 FunTech 社群網站，包含以下功能：

**項目 1：前台版面設計**
- Header：網站標題、使用者功能區（登入/註冊/個人檔案/登出）
- 次導覽列：首頁、關於我們、遊戲平台、聯絡我們、網站地圖
- 主內容區：各頁面核心內容
- Footer：版權宣告

**項目 2：資訊頁面**
- 首頁 (`index.php`)：Hero Section、關於我們、社群特色、加入我們
- 關於我們 (`about.php`)：組織介紹與理念
- 遊戲平台 (`games.php`)：動態遊戲列表與啟動功能
- 聯絡我們 (`contact.php`)：聯絡資訊表單
- 網站地圖 (`sitemap.php`)：網站結構導覽

**項目 3：登入與註冊功能**
- 登入頁面 (`login.php`)：帳號/密碼輸入、圖形驗證碼
- 註冊頁面 (`register.php`)：建立新帳號
- 個人檔案 (`profile.php`)：顯示使用者資訊
- 登出功能 (`logout.php`)

**項目 4：遊戲平台整合**
- 從 `/games` 資料夾動態讀取遊戲
- 每個遊戲包含 `index.html` 和 `game.json`（標題、描述）
- 以 `window.open()` 開啟遊戲視窗

**項目 5：遊戲結果處理**
- 遊戲透過 `window.opener` 呼叫 `receiveGameResult()` 函數
- 顯示遊戲結果（狀態、得分）
- 自動儲存至資料庫遊戲歷程

**附加功能：遊戲歷程查詢**
- 遊戲歷程頁面 (`history.php`)：查詢與篩選遊戲記錄

## 📁 專案結構

```
webj56_v1/
├── README.md                          # 專案說明文件
├── 試題/
│   └── 56屆分區賽-J17網頁技術-公開試題.pdf
│
└── web01/                             # 網站根目錄（範例崗位編號）
    ├── index.php                      # 首頁
    ├── about.php                      # 關於我們
    ├── contact.php                    # 聯絡我們
    ├── games.php                      # 遊戲平台
    ├── history.php                    # 遊戲歷程
    ├── sitemap.php                    # 網站地圖
    ├── login.php                      # 登入頁面
    ├── register.php                   # 註冊頁面
    ├── profile.php                    # 個人檔案
    ├── logout.php                     # 登出
    │
    ├── css/
    │   └── style.css                  # 主要樣式表
    │
    ├── js/
    │   └── script.js                  # 前端腳本
    │
    ├── images/
    │   └── logo.png                   # 網站 Logo
    │
    ├── includes/                      # PHP 後端模組
    │   ├── db.php                     # 資料庫連線
    │   ├── auth.php                   # 驗證與帳號管理
    │   ├── captcha.php                # 驗證碼生成
    │   ├── navbar.php                 # 導覽列元件
    │   └── save_score.php             # 遊戲分數儲存 API
    │
    ├── games/                         # 遊戲資料夾
    │   ├── 1/
    │   │   ├── index.html             # 遊戲 1：數字挑戰
    │   │   └── game.json
    │   ├── 2/
    │   │   ├── index.html             # 遊戲 2：記憶大考驗
    │   │   └── game.json
    │   └── 3/
    │       ├── index.html             # 遊戲 3
    │       └── game.json
    │
    ├── schema.sql                     # 資料庫架構（初始版本）
    └── update_schema.sql              # 資料庫架構更新
```

## 🛠️ 技術棧

### 前端技術
- **HTML5**：語意化標籤
- **CSS3**：
  - Custom Properties（CSS 變數）
  - Flexbox / Grid 佈局
  - 漸層背景與現代化視覺效果
- **JavaScript (ES6+)**：
  - 原生 JavaScript（無框架）
  - Fetch API（AJAX 請求）
  - `window.open()` / `window.opener` 跨視窗通訊
- **Bootstrap 5**：響應式佈局框架
- **Font Awesome 6**：圖示庫
- **Google Fonts**：Inter 字型

### 後端技術
- **PHP**：
  - Session 管理
  - PDO 資料庫操作
  - 密碼雜湊（`password_hash` / `password_verify`）
  - JSON API 端點
- **MySQL**：
  - 使用者資料表 (`users`)
  - 遊戲記錄表 (`game_logs`)

## 💻 本地環境安裝與執行

### 系統需求
- XAMPP（或其他包含 Apache + MySQL + PHP 的套件）
- PHP 7.4 以上
- MySQL 5.7 以上
- 瀏覽器（建議 Chrome、Edge、Firefox 最新版）

### 安裝步驟

#### 1. 安裝 XAMPP
從 [Apache Friends](https://www.apachefriends.org/) 下載並安裝 XAMPP。

#### 2. 克隆專案
```bash
git clone <repository-url>
cd webj56_v1
```

#### 3. 部署網站檔案
將 `web01` 資料夾複製至 XAMPP 的 `htdocs` 目錄：
```bash
# Windows 範例
copy web01 C:\xampp\htdocs\web01

# macOS/Linux 範例
cp -r web01 /Applications/XAMPP/htdocs/web01
```

#### 4. 啟動 XAMPP 服務
開啟 XAMPP Control Panel，啟動：
- Apache（網頁伺服器）
- MySQL（資料庫）

#### 5. 建立資料庫

**方式一：使用 phpMyAdmin**
1. 開啟瀏覽器訪問 http://localhost/phpmyadmin
2. 點選「新增」建立資料庫，名稱為 `funtech_db`
3. 選擇 `funtech_db` 資料庫
4. 點選「SQL」分頁
5. 複製 `web01/schema.sql` 的內容並執行
6. 再執行 `web01/update_schema.sql` 建立 `game_logs` 表

**方式二：使用命令列**
```bash
# 進入 MySQL（XAMPP 預設無密碼）
mysql -u root -p

# 在 MySQL 提示符下執行
CREATE DATABASE funtech_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE funtech_db;
SOURCE /path/to/web01/schema.sql;
SOURCE /path/to/web01/update_schema.sql;
EXIT;
```

#### 6. 設定資料庫連線
檢查 `web01/includes/db.php`，確認連線設定符合你的環境：
```php
$host = 'localhost';
$db   = 'funtech_db';
$user = 'root';        // XAMPP 預設
$pass = '';            // XAMPP 預設無密碼
```

#### 7. 訪問網站
開啟瀏覽器訪問：http://localhost/web01

### 預設測試帳號
根據競賽規定：
- **帳號**：`admin`
- **密碼**：`1234`

> 註：帳號在首次登入或註冊時建立。競賽規定中明確要求「帳號設定為 admin，密碼設定為 1234」。

## 🎮 遊戲系統說明

### 遊戲資料格式
每個遊戲資料夾須包含：
```json
// game.json
{
  "title": "遊戲標題",
  "description": "遊戲描述"
}
```

### 遊戲結果回傳格式
遊戲結束時，遊戲頁面應呼叫：
```javascript
// 在遊戲的 index.html 中
window.opener.receiveGameResult({
  score: 100,          // 得分
  status: 'Completed'  // 狀態
});
window.close();        // 關閉遊戲視窗
```

### 新增自訂遊戲
1. 在 `web01/games/` 下建立新資料夾（如 `4/`）
2. 放入 `index.html`（遊戲主檔）和 `game.json`（遊戲資訊）
3. 遊戲平台會自動偵測並顯示

## 📚 技能檢定重點

### CSS Selector 規範
根據試題要求，以下元素需設定指定的 ID/Class：
- `#header`：網站標題列
- `#user-nav`：使用者功能區
- `#login-link`、`#register-link`、`#profile-link`、`#logout-link`：功能連結
- `#link-nav`：次導覽列
- `#main-content`：主內容區
- `#footer`：頁腳區

### 評分項目（參考）
1. **客觀評分**：
   - 檔案結構正確性
   - 功能完整性（登入、註冊、遊戲整合）
   - CSS Selector 符合規範
   - 資料庫操作正確

2. **主觀評分**：
   - 整體視覺設計
   - 配色與品牌一致性
   - 使用者體驗流暢度
   - 程式碼品質與可維護性

### 注意事項（依競賽規定）
- 網站首頁必須為 `index.html` 或 `index.php`
- 資料庫帳號：`admin`，密碼：`1234`（未依規定扣總分 5 分）
- 競賽時可保留 30% 的試題調整空間
- 表單通常無需檢查資料正確性（除非題目特別說明）

## 📖 官方試題資料

### 本 Repository 包含
- ✅ **第 56 屆分區賽公開試題**（`試題/56屆分區賽-J17網頁技術-公開試題.pdf`）
  - 來源：選手賽前公開資料
  - 內容：模組說明、評分項目、選手注意事項
  - **註**：公開試題在正式競賽時可調整 30%

### 官方完整試題取得方式

#### ⚠️ 試題公開狀態說明
- **第 56 屆分區賽完整試題**：尚未公開發布
- **第 56 屆全國賽試題**：尚未公開發布（通常在競賽前一個月公告）

#### 官方試題查詢管道
1. **勞動部勞動力發展署技能檢定中心**
   - 官網：https://www.wdasec.gov.tw/
   - 路徑：技能競賽專區 → 競賽資料查詢與下載 → 試題資料

2. **歷屆試題公告頁面**
   - 分區賽：https://www.wdasec.gov.tw/News_Content.aspx?n=BE1CD914D1A8176B&sms=FDDD385F34312990
   - 全國賽：https://www.wdasec.gov.tw/News_Content.aspx?n=BE1CD914D1A8176B&sms=FDDD385F34312990

3. **參考歷屆試題**（已公開）
   - 第 52 屆 J17 網頁技術
   - 第 53 屆 J17 網頁技術
   - 第 55 屆全國賽試題

> **本 README 資料檢索日期**：2026 年 11 月 30 日

## 🔗 相關連結

- [勞動部勞動力發展署技能檢定中心](https://www.wdasec.gov.tw/)
- [技能競賽專區](https://www.wdasec.gov.tw/Content_List.aspx?n=AEDF927C644D9234)
- [第 56 屆全國技能競賽簡章](https://www.wdasec.gov.tw/News.aspx?n=338EAE7851985E1C&sms=8D2612FA39DF1586)
- [國際技能組織 WorldSkills](https://worldskills.org/)

## 📝 授權與使用說明

本教材基於全國技能競賽公開試題建置，僅供教學與練習使用。試題版權歸勞動部勞動力發展署技能檢定中心所有。

---

**教練註記**：本專案為輔導學生準備第 56 屆全國技能競賽網頁技術職類所建置的完整範例解答。學生可參考本專案的程式架構與實作細節，但應理解競賽中的試題會有所調整，需具備靈活應變能力。

**最後更新**：2026 年 11 月
