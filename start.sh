#!/bin/bash

echo "Starting Home Accounting Application..."
echo

# Start Laravel backend in background
echo "[1/2] Starting Laravel Backend Server..."
cd backend
php artisan serve > /dev/null 2>&1 &
BACKEND_PID=$!
cd ..
sleep 2

# Start Vue.js frontend in background
echo "[2/2] Starting Vue.js Frontend Server..."
cd frontend
npm run dev > /dev/null 2>&1 &
FRONTEND_PID=$!
cd ..
sleep 2

echo
echo "=========================================="
echo "Application started successfully!"
echo "=========================================="
echo "Backend:  http://localhost:8000"
echo "Frontend: http://localhost:5173"
echo "=========================================="
echo
echo "Backend PID: $BACKEND_PID"
echo "Frontend PID: $FRONTEND_PID"
echo
echo "Press Ctrl+C to stop..."
echo

# Trap Ctrl+C and kill processes
trap "echo; echo Stopping servers...; kill $BACKEND_PID $FRONTEND_PID 2>/dev/null; exit" INT

# Wait for processes
wait


