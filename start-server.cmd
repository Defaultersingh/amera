@echo off
set PORT=8000
echo Starting PHP server on http://localhost:%PORT%
php -S localhost:%PORT% -t .
