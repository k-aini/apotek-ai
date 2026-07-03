@echo off
echo ============================================
echo   Apotek AI Service - Install Dependencies
echo ============================================
echo.

python --version >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Python belum terinstall!
    echo Download dari: https://python.org/downloads
    echo Pastikan centang "Add Python to PATH" saat install.
    pause
    exit /b 1
)

echo [OK] Python ditemukan
echo.
echo Menginstall dependencies...
pip install -r requirements.txt

echo.
echo ============================================
echo   SELESAI! Jalankan start.bat untuk mulai.
echo ============================================
pause
