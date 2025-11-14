@echo off
REM Test script for Python API (Windows)

echo Testing Story Generator API...
echo.

set API_URL=http://localhost:8000

echo 1. Testing health endpoint...
curl -s %API_URL%/health
echo.
echo.

echo 2. Testing root endpoint...
curl -s %API_URL%/
echo.
echo.

echo 3. Testing story generation (Russian)...
curl -X POST %API_URL%/generate_story ^
  -H "Content-Type: application/json" ^
  -d "{\"age\": 7, \"language\": \"ru\", \"characters\": [\"Колобок\", \"Лиса\"]}"
echo.
echo.

echo 4. Testing story generation (Kazakh)...
curl -X POST %API_URL%/generate_story ^
  -H "Content-Type: application/json" ^
  -d "{\"age\": 6, \"language\": \"kk\", \"characters\": [\"Алдар Көсе\", \"Әйел Арстан\"]}"
echo.
echo.

echo Tests completed!
pause
