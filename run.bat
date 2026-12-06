@echo off
setlocal EnableExtensions

cd /d "%~dp0"

echo ==========================================
echo   KOSARA - Runner (Laravel)
echo ==========================================
echo.

where php >nul 2>nul
if errorlevel 1 (
  echo [ERROR] PHP tidak ditemukan di PATH.
  echo Pastikan PHP/XAMPP terpasang dan PATH sudah diset.
  echo Contoh: Z:\XAMPP\php\php.exe
  pause
  exit /b 1
)

if not exist "vendor\autoload.php" (
  echo [INFO] Folder vendor belum ada. Menjalankan composer install...
  where composer >nul 2>nul
  if errorlevel 1 (
    echo [ERROR] Composer tidak ditemukan. Install dependency dulu: composer install
    pause
    exit /b 1
  )
  call composer install
  if errorlevel 1 (
    echo [ERROR] composer install gagal.
    pause
    exit /b 1
  )
)

if not exist ".env" (
  echo [INFO] File .env belum ada. Menyalin dari .env.example...
  if exist ".env.example" (
    copy /Y ".env.example" ".env" >nul
  ) else (
    echo [ERROR] .env.example tidak ditemukan.
    pause
    exit /b 1
  )
)

REM Pastikan APP_KEY terisi
findstr /B /C:"APP_KEY=base64:" ".env" >nul 2>nul
if errorlevel 1 (
  echo [INFO] APP_KEY belum ada. Generate key...
  php artisan key:generate
)

echo.
echo [INFO] Pastikan MySQL/MariaDB (XAMPP) aktif dan database "kosara_lite" sudah ada.
echo [INFO] Jika pertama kali menjalankan, jalankan manual:
echo        php artisan migrate:fresh --seed
echo.
echo [INFO] Menjalankan server di http://127.0.0.1:8000
echo [INFO] Tekan Ctrl+C untuk berhenti.
echo.
start "" "http://127.0.0.1:8000"
php artisan serve --host=127.0.0.1 --port=8000

echo.
echo [INFO] Server berhenti.
pause
