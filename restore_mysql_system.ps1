# restore_mysql_system.ps1
# 1) Move current C:\xampp\mysql\data\mysql to a timestamped backup
# 2) Copy XAMPP backup mysql folder into data\mysql
# 3) Try to start MySQL via mysql_start.bat

$ts = (Get-Date).ToString('yyyyMMdd_HHmmss')
$src = 'C:\xampp\mysql\data\mysql'
$dst = "C:\xampp\mysql\data\mysql_corrupt_$ts"

if (Test-Path $src) {
    Write-Host "Backing up existing mysql system DB folder to: $dst"
    Rename-Item -Path $src -NewName $dst -ErrorAction Stop
}
else {
    Write-Host "No existing mysql system folder found at $src"
}

$backupSource = 'C:\xampp\mysql\backup\mysql'
if (-not (Test-Path $backupSource)) {
    Write-Host "Backup folder not found: $backupSource" -ForegroundColor Red
    exit 2
}

Write-Host "Copying backup mysql files to data folder..."
Copy-Item -Path $backupSource -Destination 'C:\xampp\mysql\data\' -Recurse -Force

Write-Host "Attempting to start MySQL via XAMPP helper (mysql_start.bat)"
cmd /c "c:\xampp\mysql_start.bat"

Write-Host "Done. Check the MySQL error log at C:\xampp\mysql\data\mysql_error.log for details." 
