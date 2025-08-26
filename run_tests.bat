@echo off
REM Stock Management System - Test Runner for Windows
REM Double-click this file to run automated tests

echo ========================================
echo Stock Management System - Test Runner
echo ========================================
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

echo PHP is available. Starting tests...
echo.

REM Run the automated test
php tests/TestRunner.php

echo.
echo ========================================
echo Test completed!
echo ========================================
echo.
echo Press any key to exit...
pause >nul
