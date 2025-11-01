@echo off
echo Creating PostgreSQL database: home_accounting
echo.

REM Укажите правильный путь к psql.exe на вашем компьютере
REM Обычные пути:
REM "C:\Program Files\PostgreSQL\15\bin\psql.exe"
REM "C:\Program Files\PostgreSQL\14\bin\psql.exe"
REM "C:\Program Files\PostgreSQL\16\bin\psql.exe"

set PSQL_PATH="C:\Program Files\PostgreSQL\15\bin\psql.exe"

REM Проверьте, существует ли psql
if not exist %PSQL_PATH% (
    echo PostgreSQL не найден по пути: %PSQL_PATH%
    echo Пожалуйста, укажите правильный путь к psql.exe в этом файле
    echo.
    echo Или запустите вручную:
    echo psql -U postgres -c "CREATE DATABASE home_accounting;"
    pause
    exit /b 1
)

echo Подключение к PostgreSQL...
echo Введите пароль для пользователя postgres когда будет запрошено
echo.

%PSQL_PATH% -U postgres -c "CREATE DATABASE home_accounting;" 2>nul

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ==========================================
    echo База данных успешно создана!
    echo ==========================================
    echo Имя базы данных: home_accounting
    echo.
) else (
    echo.
    echo ==========================================
    echo ОШИБКА при создании базы данных
    echo ==========================================
    echo.
    echo Возможные причины:
    echo 1. Неправильный пароль postgres
    echo 2. База данных уже существует
    echo 3. PostgreSQL не запущен
    echo.
    echo Попробуйте создать базу вручную:
    echo psql -U postgres
    echo CREATE DATABASE home_accounting;
    echo.
)

pause


