@echo off
title Saffron Table
cd /d "%~dp0"
set PHP=C:\xampp\php\php.exe
if not exist "%PHP%" set PHP=php

rem Start MySQL if XAMPP is installed
tasklist | find /i "mysqld.exe" >nul
if errorlevel 1 if exist C:\xampp\mysql\bin\mysqld.exe start "" /min C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\xampp\mysql\bin\my.ini --standalone

if not exist .env copy .env.example .env >nul
findstr /b /c:"APP_KEY=base64" .env >nul || "%PHP%" artisan key:generate

echo Starting Saffron Table at http://127.0.0.1:8000
echo Close this window to stop the website.
timeout /t 3 >nul
start "" http://127.0.0.1:8000
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
pause
