$ErrorActionPreference = 'Stop'

$env:PATH = "$env:USERPROFILE\scoop\apps\nodejs-lts\current;$env:USERPROFILE\scoop\shims;$env:PATH"
$env:PHP_INI_SCAN_DIR = "$env:USERPROFILE\scoop\apps\php84\current\cli;$env:USERPROFILE\scoop\apps\php84\current\cli\conf.d;"

$mysqlRunning = Get-NetTCPConnection -LocalPort 3306 -State Listen -ErrorAction SilentlyContinue
if (-not $mysqlRunning) {
    Write-Host "Menjalankan MySQL LTS di port 3306..."
    Start-Process -FilePath "$env:USERPROFILE\scoop\apps\mysql-lts\current\bin\mysqld.exe" `
        -ArgumentList "--defaults-file=$env:USERPROFILE\scoop\apps\mysql-lts\current\my.ini --console" `
        -WindowStyle Hidden
    Start-Sleep -Seconds 3
}

Write-Host "Membuka server Laravel di http://127.0.0.1:8000 ..."
php artisan serve --host=127.0.0.1 --port=8000
