@echo off
REM Setup script for Windows
echo.
echo ======================================"
echo Full Stack Application Setup
echo ======================================"
echo.

echo Setting up Backend...
cd /d "%~dp0backend"
echo.
echo Installing backend dependencies...
call composer install

cd /d "%~dp0"

echo.
echo Setting up Frontend...
cd /d "%~dp0frontend"
echo.
echo Installing frontend dependencies...
call npm install

cd /d "%~dp0"

echo.
echo ======================================"
echo Setup complete!
echo ======================================"
echo.
echo To start the application:
echo 1. Backend: cd backend ^&^& php spark serve
echo 2. Frontend: cd frontend ^&^& npm start
echo.
pause
