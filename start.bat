@echo off
echo Starting Home Accounting Application...
echo.

echo [1/4] Starting Laravel Backend Server...
start "Laravel Backend" cmd /k "cd backend && php artisan serve"
timeout /t 3 /nobreak >nul

echo [2/4] Starting Vue.js Frontend Server...
start "Vue.js Frontend" cmd /k "cd frontend && npm run dev"
timeout /t 3 /nobreak >nul

echo.
echo ==========================================
echo Application started successfully!
echo ==========================================
echo Backend:  http://localhost:8000
echo Frontend: http://localhost:5173
echo ==========================================
echo.
echo Press any key to close this window...
pause >nul


