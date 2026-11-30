@echo off
title AUTORA - Luxury Automotive & Car Showroom (Dhaka, Bangladesh)
color 0E
cls
echo ======================================================================
echo                  AUTORA - LUXURY AUTOMOTIVE SHOWROOM
echo          Dhaka, Bangladesh - Premier Portfolio by Webmaker
echo ======================================================================
echo.

cd /d "%~dp0"

set PHP_BIN="%~dp0..\car\php\php.exe"

if exist %PHP_BIN% (
    echo [OK] Using portable PHP 8.3 build from local environment...
    set PHP_CMD=%PHP_BIN%
) else (
    echo [INFO] Searching system PATH for php...
    where php >nul 2>nul
    if %errorlevel% equ 0 (
        set PHP_CMD=php
    ) else (
        echo [ERROR] PHP was not found! Please check car\php folder.
        pause
        exit /b 1
    )
)

echo [OK] Starting local showroom server on http://localhost:8000 ...
echo [OK] Opening your browser...
start http://localhost:8000

echo.
echo ======================================================================
echo Showroom is LIVE at: http://localhost:8000
echo Press Ctrl+C in this window to stop the server at any time.
echo ======================================================================
echo.

%PHP_CMD% -S localhost:8000
pause
