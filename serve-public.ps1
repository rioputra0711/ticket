# Menjalankan aplikasi ticket lewat ngrok (akses dari internet).
#
# Alur:
#   1. Pastikan MySQL XAMPP hidup
#   2. Pastikan php artisan serve hidup di port 8000
#   3. Buka tunnel ngrok ke port 8000
#   4. Set APP_URL sesuai URL ngrok, lalu clear cache config
#
# Jalankan:  powershell -ExecutionPolicy Bypass -File serve-public.ps1

$ErrorActionPreference = 'Stop'

$ProjectRoot = $PSScriptRoot
$Port = 8000
$NgrokApi = 'http://127.0.0.1:4040/api/tunnels'

# --- 1. Cek MySQL ------------------------------------------------------------
$mysql = Get-Process mysqld -ErrorAction SilentlyContinue
if (-not $mysql) {
    Write-Host '[!] MySQL belum jalan. Menyalakan XAMPP MySQL...' -ForegroundColor Yellow
    $mysqld = 'C:\xampp\mysql\bin\mysqld.exe'
    if (Test-Path $mysqld) {
        Start-Process -FilePath $mysqld -ArgumentList '--defaults-file=C:\xampp\mysql\bin\my.ini' -WindowStyle Hidden
        Start-Sleep -Seconds 6
    } else {
        Write-Host '[X] mysqld.exe tidak ditemukan. Nyalakan MySQL dari XAMPP Control Panel.' -ForegroundColor Red
        exit 1
    }
}
Write-Host '[v] MySQL jalan' -ForegroundColor Green

# --- 2. Cek server Laravel ---------------------------------------------------
$serverUp = $false
try {
    $probe = Invoke-WebRequest -UseBasicParsing "http://127.0.0.1:$Port/" -TimeoutSec 4
    $serverUp = $probe.StatusCode -eq 200
} catch {
    $serverUp = $false
}

if (-not $serverUp) {
    Write-Host "[!] Menjalankan php artisan serve di port $Port..." -ForegroundColor Yellow
    Start-Process -FilePath 'php' `
        -ArgumentList 'artisan', 'serve', '--host=127.0.0.1', "--port=$Port" `
        -WorkingDirectory $ProjectRoot `
        -WindowStyle Hidden
    Start-Sleep -Seconds 4
}
Write-Host "[v] Server lokal siap di http://127.0.0.1:$Port" -ForegroundColor Green

# --- 3. Tunnel ngrok ---------------------------------------------------------
$tunnelRunning = $false
try {
    $existing = Invoke-RestMethod -Uri $NgrokApi -TimeoutSec 3
    $tunnelRunning = @($existing.tunnels).Count -gt 0
} catch {
    $tunnelRunning = $false
}

if (-not $tunnelRunning) {
    Write-Host "[!] Membuka tunnel ngrok ke port $Port..." -ForegroundColor Yellow
    Start-Process -FilePath 'ngrok' `
        -ArgumentList 'http', "$Port", '--log=stdout' `
        -WindowStyle Hidden
    Start-Sleep -Seconds 6
}

# --- 4. Ambil URL publik -----------------------------------------------------
$publicUrl = $null
for ($i = 0; $i -lt 10; $i++) {
    try {
        $data = Invoke-RestMethod -Uri $NgrokApi -TimeoutSec 3
        $https = @($data.tunnels) | Where-Object { $_.proto -eq 'https' } | Select-Object -First 1
        if ($https) {
            $publicUrl = $https.public_url
            break
        }
    } catch {
        Start-Sleep -Seconds 2
    }
}

if (-not $publicUrl) {
    Write-Host '[X] Tidak bisa membaca URL ngrok. Cek dashboard http://127.0.0.1:4040' -ForegroundColor Red
    exit 1
}

Write-Host ''
Write-Host '========================================' -ForegroundColor Cyan
Write-Host "  URL publik : $publicUrl" -ForegroundColor Cyan
Write-Host '========================================' -ForegroundColor Cyan
Write-Host ''

# --- 5. Sinkronkan APP_URL ---------------------------------------------------
$envFile = Join-Path $ProjectRoot '.env'
$content = Get-Content $envFile -Raw
if ($content -match '(?m)^APP_URL=') {
    $content = $content -replace '(?m)^APP_URL=.*$', "APP_URL=$publicUrl"
} else {
    $content = $content.TrimEnd() + "`nAPP_URL=$publicUrl`n"
}
[IO.File]::WriteAllText($envFile, $content, (New-Object System.Text.UTF8Encoding($false)))

Push-Location $ProjectRoot
php artisan config:clear 2>&1 | Out-Null
Pop-Location

Write-Host "[v] APP_URL diset ke $publicUrl" -ForegroundColor Green
Write-Host ''
Write-Host 'Catatan:' -ForegroundColor Yellow
Write-Host '  - URL berubah setiap ngrok dijalankan ulang.'
Write-Host '  - Laptop, MySQL, dan skrip ini harus tetap hidup.'
Write-Host '  - Tutup dengan: Stop-Process -Name ngrok,php -ErrorAction SilentlyContinue'
