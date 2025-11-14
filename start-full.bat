@echo off
chcp 65001 > nul
echo ========================================
echo     Tales - Генератор сказок
echo ========================================
echo.

REM Добавление PHP в PATH
set PATH=C:\php-8.4.14;%PATH%

REM Проверка запуска Python API
echo [1/3] Проверка Python API на http://localhost:8000...
curl -s http://localhost:8000/health > nul 2>&1
if %errorlevel% neq 0 (
    echo Python API не запущен!
    echo Запустите сначала: start-api.bat
    echo.
    pause
    exit /b 1
)
echo ✓ Python API работает
echo.

REM Запуск Yii2 сервера
echo [2/3] Запуск Yii2 веб-сервера...
cd yii2-app
start "Yii2 Server" cmd /k "php yii serve --port=8080"
timeout /t 3 /nobreak > nul
echo ✓ Yii2 сервер запущен
echo.

REM Открытие браузера
echo [3/3] Открытие веб-интерфейса...
start http://localhost:8080/index.php?r=story
echo ✓ Браузер открыт
echo.

echo ========================================
echo Система запущена!
echo ========================================
echo Python API: http://localhost:8000
echo Yii2 App:   http://localhost:8080
echo Story Gen:  http://localhost:8080/index.php?r=story
echo ========================================
echo.
echo Нажмите любую клавишу для выхода...
pause > nul
