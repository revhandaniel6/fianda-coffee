@echo off
echo Menjalankan Fianda Coffee Roastery and Eatery Payakumbuh (Fullstack PHP + SQLite)...
echo Buka di browser: http://127.0.0.1:8080
echo Panel Kasir:     http://127.0.0.1:8080/admin.php  (kasir / fianda146)
echo.
php -S 127.0.0.1:8080 -t "%~dp0public"
pause
