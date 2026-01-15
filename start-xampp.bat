@echo off
REM XAMPP Auto-Start Script
REM This script starts Apache and MySQL automatically

echo Starting XAMPP Services...
echo.

REM Start Apache
echo Starting Apache Web Server...
cd C:\xampp\apache\bin\
start httpd.exe

REM Wait a moment for Apache to start
timeout /t 3 /nobreak

REM Start MySQL
echo Starting MySQL Database...
cd C:\xampp\mysql\bin\
start mysqld.exe

echo.
echo XAMPP Services Started!
echo Apache: http://localhost
echo MySQL: Ready
echo.
echo Your Garment Inventory System is now accessible at:
echo http://172.20.10.3/New%%20folder/project/
echo.
pause
