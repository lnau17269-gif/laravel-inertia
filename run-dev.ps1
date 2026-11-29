$project = "C:\laragon\www\laravel-inertia"
$php = "C:\laragon\bin\php\php-8.5.11-Win32-vs17-x64\php.exe"
$npm = "C:\Program Files\nodejs\npm.cmd"

Write-Host "Starting Laravel backend..."
Start-Process powershell -ArgumentList @(
    "-NoLogo",
    "-NoExit",
    "-Command",
    "Set-Location '$project'; & '$php' artisan serve --host=127.0.0.1 --port=8000"
) -WindowStyle Normal

Write-Host "Starting Vite frontend..."
Start-Process powershell -ArgumentList @(
    "-NoLogo",
    "-NoExit",
    "-Command",
    "Set-Location '$project'; & '$npm' run dev -- --host 127.0.0.1"
) -WindowStyle Normal

Write-Host ""
Write-Host "Frontend: http://127.0.0.1:5173/"
Write-Host "Backend:  http://127.0.0.1:8000"
