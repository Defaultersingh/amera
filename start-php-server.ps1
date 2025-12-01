param(
  [int]$Port = 8000
)

Write-Host "Starting PHP built-in server at http://localhost:$Port (press Ctrl+C to stop)"
php -S "localhost:$Port" -t .
