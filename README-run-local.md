# How to preview and run this project locally in VS Code

There are two common ways to preview your site from inside VS Code depending on what you need:

1) Static preview (Live Server extension)
   - Use the Live Server extension for static HTML, CSS and JS. It does not execute PHP files — the server will serve .php files as plain text. 

2) PHP pages (recommended for this repository)
   - This project uses PHP files (booking.php, contact.php, custom-tour.php). Live Server won't execute those. To preview pages that require PHP you must run a PHP-capable server.

How to run a local PHP dev server (recommended):

Requirements: PHP installed and available in your PATH (run `php -v` to check).

Option A — use the included VS Code Task & Launch:
  1. Open the project in VS Code.
  2. Run the task: Terminal → Run Task… → Start PHP Dev Server (this starts: `php -S localhost:8000 -t .`).
  3. Then use the Launch configuration: Run → Start Debugging → "Open site in browser (http://localhost:8000)". This will open http://localhost:8000 in Chrome (or your selected browser).

Option B — quick command line (PowerShell):
  - From the project root run:

```powershell
# PowerShell
.\start-php-server.ps1
# or specify a port
.\start-php-server.ps1 -Port 8000
```

Option C — quick command line (cmd):
  - From the project root run:

```cmd
start-server.cmd
```

Notes and troubleshooting:
- If you want to preview static pages only (no PHP execution) you can continue to use Live Server — but PHP handlers won't run.
- If you don't have PHP installed, install it (https://www.php.net/downloads) or use a package like XAMPP/WAMP which includes PHP and a full stack.
- If the port is already used, pick another port (e.g. 8080) and update the task/command accordingly.

If you'd like, I can also add a VS Code status-bar command, or convert the project to static-only previews for Live Server. Which would you prefer?
