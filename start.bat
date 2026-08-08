@echo off
title Apotek AI Service - Port 5001
echo ============================================
echo   Apotek AI Service
echo   http://localhost:5001
echo   http://localhost:5001/docs  (Swagger UI)
echo ============================================
echo.
echo [Ctrl+C] untuk stop
echo.
"%LOCALAPPDATA%\Programs\Python\Python313\python.exe" main.py
pause
