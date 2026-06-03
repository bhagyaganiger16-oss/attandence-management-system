<#
fix_mysql.ps1
Automatic helper to detect and start MySQL (XAMPP) on Windows.
What it does:
 - Checks if MySQL is listening on common ports (3306, 3307)
 - Attempts to start the Windows "mysql" service if present
 - If service start fails, attempts to start XAMPP's mysqld.exe directly
 - Re-checks ports and reports result
#>

param(
    [int[]]$Ports = @(3307,3306),
    [string]$XamppPath = 'C:\xampp'
)

function Test-PortListening {
    param($port)
    try {
        $res = Test-NetConnection -ComputerName 127.0.0.1 -Port $port -WarningAction SilentlyContinue
        return [bool]$res.TcpTestSucceeded
    }
    catch {
        return $false
    }
}

Write-Host "Checking MySQL ports: $($Ports -join ', ')"

foreach ($p in $Ports) {
    if (Test-PortListening -port $p) {
        Write-Host "MySQL already listening on port $p. No action required." -ForegroundColor Green
        exit 0
    }
}

Write-Host "No MySQL listener found. Trying to start MySQL service (if installed) or XAMPP MySQL." -ForegroundColor Yellow

# Try to start Windows service named 'mysql' or 'MySQL'
$svcNames = @('mysql','MySQL')
$started = $false
foreach ($s in $svcNames) {
    try {
        $svc = Get-Service -Name $s -ErrorAction SilentlyContinue
        if ($svc) {
            if ($svc.Status -ne 'Running') {
                Write-Host "Starting service '$s'..."
                Start-Service -Name $s -ErrorAction SilentlyContinue
                Start-Sleep -Seconds 5
            }
            if ((Get-Service -Name $s).Status -eq 'Running') {
                Write-Host "Service '$s' is running." -ForegroundColor Green
                $started = $true
                break
            }
        }
    }
    catch {
        # ignore
    }
}

if (-not $started) {
    # Try to start XAMPP mysqld directly
    $mysqld = Join-Path -Path $XamppPath -ChildPath 'mysql\bin\mysqld.exe'
    if (Test-Path $mysqld) {
        Write-Host "Attempting to start mysqld.exe from $mysqld"
        try {
            # Start without creating a visible window
            Start-Process -FilePath $mysqld -ArgumentList '--console' -WindowStyle Hidden -ErrorAction SilentlyContinue
            Start-Sleep -Seconds 6
        }
        catch {
            Write-Host "Failed to launch mysqld.exe: $_" -ForegroundColor Red
        }
    }
    else {
        Write-Host "Cannot find mysqld.exe at expected path: $mysqld" -ForegroundColor Red
    }
}

# Re-check ports
foreach ($p in $Ports) {
    if (Test-PortListening -port $p) {
        Write-Host "Success: MySQL is now listening on port $p" -ForegroundColor Green
        exit 0
    }
}

Write-Host "Failed to start MySQL or no listener detected on ports $($Ports -join ', ')." -ForegroundColor Red
Write-Host "Next steps: open XAMPP Control Panel and start MySQL, or check MySQL error logs in $XamppPath\mysql\data\mysql_error.log" -ForegroundColor Yellow
exit 2
