## 資料夾介紹

- `src/assets/`: 系統使用到的圖片檔和svg檔
- `src/foreign/`: 顯示外國企業資訊的程式碼
- `src/tool/`: 爬蟲104職缺、Dcard評論、以及公視新聞的Python程式碼
- `src/sentient/`: 對Dcard評論進行段詞的程式碼
- `src/supply-chain/`: 每個產業鏈地圖的程式碼

## 開發工具安裝與設定

1. 從 https://www.apachefriends.org/download.html 下載並安裝 XAMPP
2. 從 https://www.python.org 下載 Python3
3. 安裝好xampp後，在xampp資料夾打開htdocs資料夾（C:/xampp/htdocs），清空htdocs資料夾裡面的所有檔案，再將src資料夾裡的所有檔案複製到htdocs資料夾裡面
4. 開啟`xampp/php/php.ini`文字檔，將第934行的`;extention=intl`改成`extension=intl`並儲存
5. 開啟XAMPP並啟動Apache和MySQL（按下Start）
6. 開啟`import-database.bat`，這會把資料庫匯入到系統，可能會花一點時間
7. 在`xampp/htdocs/tool`資料夾中開啟cmd（命令提示字元），輸入`pip install -r requirements.txt`
8. 在`xampp/htdocs/sentient`資料夾中開啟cmd，輸入`pip install -r requirements.txt`

## 安裝成功驗證

### 網站

1. 開啟XAMPP並啟動Apache和MySQL（按下Start），如原本就是啟動的請先停止（按下Stop）後再啟動。
2. 在瀏覽器開啟 `http://localhost/search.php?id=2330`

若網站有成功顯示，代表資料庫有匯入成功，且網站的各個php檔案有正常執行。

### 爬蟲

1. 開啟XAMPP並啟動Apache和MySQL（按下Start），如原本就是啟動的請先停止（按下Stop）後再啟動。
2. 在`xampp/tool`中開啟cmd，輸入`uvicorn main:app --reload`
2. 在瀏覽器開啟`tool.html`

若瀏覽器有成功顯示tool.html的內容，則爬蟲腳本有正常執行。
