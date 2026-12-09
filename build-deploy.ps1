# ------------------------------------------------------------------
#  Builds build\deenthebookman-deploy.zip, ready to upload to cPanel.
#  Usage (PowerShell, in the project folder):   .\build-deploy.ps1
#  Needs: PHP 8.2+ and Composer on this computer.
# ------------------------------------------------------------------
# Native tools (composer, php, tar) write progress to stderr; exit codes are checked explicitly instead.
$ErrorActionPreference = 'Continue'
$root  = $PSScriptRoot
$out   = Join-Path $root 'build'
$stage = Join-Path $out 'deenthebookman'
$zip   = Join-Path $out 'deenthebookman-deploy.zip'

Write-Host '1/5  Preparing build folder...'
if (Test-Path $stage) { Remove-Item $stage -Recurse -Force -ErrorAction Stop }
if (Test-Path $zip)   { Remove-Item $zip -Force -ErrorAction Stop }
New-Item -ItemType Directory -Force -ErrorAction Stop $stage | Out-Null

Write-Host '2/5  Copying project files...'
$skipDirs  = @('.git', '.github', '.claude', '.idea', '.vscode', 'build', 'node_modules', 'vendor', 'tests', 'design') | ForEach-Object { Join-Path $root $_ }
$skipFiles = @('.env', '.env.backup', 'database.sqlite', '*.log', 'installed.lock', '.phpunit.result.cache', 'build-deploy.ps1')
robocopy $root $stage /E /NFL /NDL /NJH /NJS /NP /XD $skipDirs /XF $skipFiles | Out-Null
if ($LASTEXITCODE -ge 8) { throw "Copy failed (robocopy exit code $LASTEXITCODE)" }

# Remove local runtime data but keep the folder structure (.gitignore / .gitkeep / .htaccess files)
$cleanDirs = @(
  'storage\framework\cache\data', 'storage\framework\sessions', 'storage\framework\views',
  'storage\logs', 'storage\app\private', 'storage\app\public', 'bootstrap\cache',
  'public\uploads\books', 'public\uploads\posts'
)
foreach ($d in $cleanDirs) {
  $p = Join-Path $stage $d
  if (Test-Path $p) {
    Get-ChildItem $p -Force | Where-Object { $_.Name -notin @('.gitignore', '.gitkeep', '.htaccess') } | Remove-Item -Recurse -Force
  }
}

Write-Host '3/5  Installing production dependencies (composer install --no-dev)...'
composer install --no-dev --optimize-autoloader --no-interaction --no-progress --working-dir "$stage"
if ($LASTEXITCODE -ne 0) { throw 'composer install failed' }

Write-Host '4/5  Checking the app boots...'
Push-Location $stage
try {
  php artisan --version
  if ($LASTEXITCODE -ne 0) { throw 'artisan failed to boot' }
} finally { Pop-Location }
# artisan may have written cache files while booting - clear them again
Get-ChildItem (Join-Path $stage 'bootstrap\cache') -Force | Where-Object { $_.Name -notin @('.gitignore', 'packages.php', 'services.php') } | Remove-Item -Force

Write-Host '5/5  Creating zip...'
# Windows' built-in tar writes zip entries with forward slashes, so they extract correctly on Linux servers
& "$env:SystemRoot\System32\tar.exe" -a -c -f "$zip" -C "$stage" .
if ($LASTEXITCODE -ne 0) { throw 'zip failed' }

$size = [math]::Round((Get-Item $zip).Length / 1MB, 1)

# Fresh secrets to paste into the server's .env (no SSH needed on the server)
Push-Location $stage
try { $appKey = (php artisan key:generate --show).Trim() } finally { Pop-Location }
$bytes = New-Object byte[] 24
[System.Security.Cryptography.RandomNumberGenerator]::Create().GetBytes($bytes)
$installKey = -join ($bytes | ForEach-Object { $_.ToString('x2') })

Write-Host ''
Write-Host "Done: $zip ($size MB)" -ForegroundColor Green
Write-Host ''
Write-Host 'Paste these two lines into the .env file on the server:' -ForegroundColor Yellow
Write-Host "APP_KEY=$appKey"
Write-Host "INSTALL_KEY=$installKey"
Write-Host ''
Write-Host 'Next: follow DEPLOY-CPANEL.md'
