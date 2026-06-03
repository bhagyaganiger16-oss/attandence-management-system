@echo off
:: Register a scheduled task to run the auto-fix loop at user logon with highest privileges
:: Run this script as Administrator to create the scheduled task.
set "TASKNAME=XAMPP_MySQL_AutoFix"
set "SCRIPT=%~dp0xampp_mysql_auto_fix_loop.bat"
if not exist "%SCRIPT%" (
  echo Script not found: %SCRIPT%
  pause
  exit /b 1
)

















exit /b 0pause)  echo Failed to create scheduled task. You may need to run this script as Administrator.) else (  echo It will run at user logon with elevated privileges. To trigger immediately, log off and log in or run the script manually.  echo Task created: %TASKNAME%if %errorlevel%==0 (schtasks /Create /SC ONLOGON /RL HIGHEST /TN "%TASKNAME%" /TR "\"%SCRIPT%\"" /F >nul 2>&1echo Registering scheduled task %TASKNAME% to run at logon with highest privileges...
:: Create task to run at system startup with highest privileges)  schtasks /Delete /TN "%TASKNAME%" /F >nul 2>&1  echo Deleting existing scheduled task %TASKNAME%...schtasks /Query /TN "%TASKNAME%" >nul 2>&1 && (:: Delete existing task if present