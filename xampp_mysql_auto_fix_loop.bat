@echo off
setlocal enabledelayedexpansion





































exit /b 0endlocal)  goto :RETRY  timeout /t %SLEEP_SECONDS% /nobreak >nul  echo Waiting %SLEEP_SECONDS% seconds before next attempt...  )    exit /b 2    pause    echo Check the generated log file(s) and paste here for further analysis.    echo Reached max retries (%MAX_RETRIES%). Giving up.  if %COUNT% GEQ %MAX_RETRIES% (  echo MySQL not running after attempt %COUNT%.) else (  exit /b 0  pause  echo MySQL appears to be running. Exiting loop.if %errorlevel%==0 (tasklist /FI "IMAGENAME eq mysqld.exe" | findstr mysqld.exe >nul 2>&1echo Checking for mysqld.exe...call "%FIX%"echo ===== Attempt %COUNT% of %MAX_RETRIES% =====set /a COUNT+=1
:RETRYset /a COUNT=0set SLEEP_SECONDS=10set MAX_RETRIES=12
:: Configuration)  exit /b 1  pause  echo Required script not found: %FIX%if not exist "%FIX%" (set "FIX=%ROOT%xampp_mysql_auto_fix.bat"set "ROOT=%~dp0":: Looping auto-fix wrapper