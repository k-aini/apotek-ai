@echo off
echo ============================================
echo   Install Apotek AI sebagai Windows Service
echo   (Jalankan sebagai Administrator!)
echo ============================================
echo.

:: Cek apakah NSSM ada
if not exist "nssm.exe" (
    echo [ERROR] nssm.exe tidak ditemukan di folder ini!
    echo Download dari: https://nssm.cc/download
    echo Letakkan nssm.exe di folder D:\apotek-ai\
    pause
    exit /b 1
)

:: Cari path Python
for /f "tokens=*" %%i in ('where python') do set PYTHON_PATH=%%i
if "%PYTHON_PATH%"=="" (
    echo [ERROR] Python tidak ditemukan di PATH!
    pause
    exit /b 1
)

echo [OK] Python ditemukan: %PYTHON_PATH%
echo.

:: Install service
nssm.exe install "ApotekAI" "%PYTHON_PATH%" "D:\apotek-ai\main.py"
nssm.exe set "ApotekAI" AppDirectory "D:\apotek-ai"
nssm.exe set "ApotekAI" DisplayName "Apotek AI Service (FastAPI)"
nssm.exe set "ApotekAI" Description "Python ML Service untuk Smart Reorder & Demand Forecast"
nssm.exe set "ApotekAI" Start SERVICE_AUTO_START
nssm.exe set "ApotekAI" AppStdout "D:\apotek-ai\logs\service.log"
nssm.exe set "ApotekAI" AppStderr "D:\apotek-ai\logs\error.log"
nssm.exe set "ApotekAI" AppRotateFiles 1
nssm.exe set "ApotekAI" AppRotateBytes 10485760

:: Buat folder logs
if not exist "D:\apotek-ai\logs" mkdir "D:\apotek-ai\logs"

:: Start service
nssm.exe start "ApotekAI"

echo.
echo ============================================
echo   Selesai! Service "ApotekAI" sudah aktif.
echo   Cek status: sc query ApotekAI
echo   Stop: nssm stop ApotekAI
echo   Hapus: nssm remove ApotekAI confirm
echo ============================================
pause
