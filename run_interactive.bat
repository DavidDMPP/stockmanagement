@echo off
REM Stock Management System - Interactive Test for Windows
REM Double-click this file to run interactive tests

echo ==========================================
echo Stock Management System - Interactive Test
echo ==========================================
echo.

REM Check if PHP is available
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP is not installed or not in PATH
    echo Please install PHP and add it to your system PATH
    echo.
    pause
    exit /b 1
)

echo PHP is available. Starting interactive test...
echo.
echo Use this tool to test individual features manually.
echo Follow the on-screen menu to navigate through different tests.
echo.

REM Run the interactive test
php tests/InteractiveTest.php

echo.
echo ==========================================
echo Interactive test session ended.
echo ==========================================
echo.
echo Press any key to exit...
pause >nul
