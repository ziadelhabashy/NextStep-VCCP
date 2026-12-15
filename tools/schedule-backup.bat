@echo off
rem NextStep: create the weekly backup task (task M8, NFR-09).
rem Double-click this file once on the laptop that runs the demo.
rem It adds "NextStep weekly backup" to Windows Task Scheduler: every Friday
rem at 20:00 it runs tools\backup.bat (MySQL must be running at that time).
rem Run it again to change nothing but the time; /F replaces the old task.

set "TASKNAME=NextStep weekly backup"
set "BACKUP=%~dp0backup.bat"

schtasks /Create /TN "%TASKNAME%" /TR "\"%BACKUP%\"" /SC WEEKLY /D FRI /ST 20:00 /F
if errorlevel 1 (
  echo.
  echo Could not create the task. Right-click this file and choose "Run as administrator".
  pause
  exit /b 1
)

echo.
schtasks /Query /TN "%TASKNAME%" /FO LIST
echo.
echo Done. To test it now: open Task Scheduler, right-click "%TASKNAME%", Run,
echo then check backups\ for a new file and logs\backup.log for "Backup saved".
pause
