# Script Backup Harian Database PostgreSQL - Gedhang Metropolitan
$ErrorActionPreference = "Stop"

$projectRoot = Split-Path -Parent $PSScriptRoot
$envFile     = Join-Path $projectRoot ".env"
$backupDir   = Join-Path $projectRoot "writable\backups"
$pgDump      = "C:\Program Files\PostgreSQL\16\bin\pg_dump.exe"

if (-not (Test-Path $pgDump)) {
    throw "pg_dump.exe tidak ditemukan di $pgDump"
}

if (-not (Test-Path $backupDir)) {
    New-Item -ItemType Directory -Path $backupDir -Force | Out-Null
}

# Ambil password database dari .env agar tidak hardcode di script
$dbPass = ""
if (Test-Path $envFile) {
    $line = Get-Content $envFile | Where-Object { $_ -match '^\s*database\.default\.password\s*=' } | Select-Object -First 1
    if ($line) {
        $dbPass = ($line -split '=', 2)[1].Trim().Trim('"').Trim("'")
    }
}

$env:PGPASSWORD = $dbPass
$timestamp      = Get-Date -Format "yyyy-MM-dd_HHmm"
$outputFile     = Join-Path $backupDir "gedhang_metropolitan_$timestamp.sql"

& $pgDump -h localhost -p 5432 -U postgres -d gedhang_metropolitan -f $outputFile
$env:PGPASSWORD = ""

if ($LASTEXITCODE -ne 0) {
    throw "Backup gagal dengan kode keluar $LASTEXITCODE"
}

# Hapus backup yang lebih lama dari 14 hari agar penyimpanan tetap hemat
Get-ChildItem $backupDir -Filter "gedhang_metropolitan_*.sql" |
    Where-Object { $_.LastWriteTime -lt (Get-Date).AddDays(-14) } |
    Remove-Item -Force

Write-Output "Backup berhasil disimpan: $outputFile"
