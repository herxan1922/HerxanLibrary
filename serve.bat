@echo off
REM Jalankan Laravel + Vite bareng dan buka untuk jaringan lokal

REM Ambil IP laptop di jaringan
for /f "tokens=2 delims=:" %%I in ('ipconfig ^| findstr /C:"IPv4 Address"') do set IP=%%I
set IP=%IP: =%

echo Menjalankan Laravel di %IP%:8000
start cmd /k "php artisan serve --host=%IP% --port=8000"

echo Menjalankan Vite di %IP%:5173
start cmd /k "npm run dev -- --host %IP%"

pause
