@echo off
REM ============================================
REM CrossChex Attendance Sync Runner
REM ============================================
REM This batch file runs the sync_attendance.php script
REM Schedule this in Windows Task Scheduler to run every 5 minutes
REM
REM Task Scheduler Setup:
REM 1. Open Task Scheduler
REM 2. Create Basic Task
REM 3. Name: "CrossChex Sync"
REM 4. Trigger: Daily, repeat every 5 minutes for 24 hours
REM 5. Action: Start program
REM 6. Program: C:\xampp\htdocs\bio\run_sync.bat
REM ============================================

REM Change to the bio directory
cd /d C:\xampp\htdocs\bio

REM Run the PHP sync script
C:\xampp\php\php.exe sync_attendance.php

REM Exit with the PHP script's return code
exit /b %ERRORLEVEL%
