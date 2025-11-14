# PHP and Composer Installation Script for Windows
Write-Host "=== Installing PHP and Composer ===" -ForegroundColor Green

$phpVersion = "8.2.26"
$phpUrl = "https://windows.php.net/downloads/releases/php-8.2.26-nts-Win32-vs16-x64.zip"
$composerUrl = "https://getcomposer.org/download/latest-stable/composer.phar"

$installDir = "C:\php"
$phpDir = "$installDir\php"
$composerDir = "$installDir"

# Create installation directory
Write-Host "Creating directory $installDir..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path $installDir | Out-Null
New-Item -ItemType Directory -Force -Path $phpDir | Out-Null

# Download PHP
Write-Host "Downloading PHP $phpVersion..." -ForegroundColor Yellow
$phpZip = "$env:TEMP\php.zip"
Invoke-WebRequest -Uri $phpUrl -OutFile $phpZip -UseBasicParsing

# Extract PHP
Write-Host "Extracting PHP..." -ForegroundColor Yellow
Expand-Archive -Path $phpZip -DestinationPath $phpDir -Force
Remove-Item $phpZip

# Configure php.ini
Write-Host "Configuring php.ini..." -ForegroundColor Yellow
Copy-Item "$phpDir\php.ini-development" "$phpDir\php.ini"

# Enable required extensions
$phpIni = Get-Content "$phpDir\php.ini"
$phpIni = $phpIni -replace ';extension=curl', 'extension=curl'
$phpIni = $phpIni -replace ';extension=fileinfo', 'extension=fileinfo'
$phpIni = $phpIni -replace ';extension=mbstring', 'extension=mbstring'
$phpIni = $phpIni -replace ';extension=openssl', 'extension=openssl'
$phpIni = $phpIni -replace ';extension=pdo_mysql', 'extension=pdo_mysql'
$phpIni | Set-Content "$phpDir\php.ini"

# Download Composer
Write-Host "Downloading Composer..." -ForegroundColor Yellow
Invoke-WebRequest -Uri $composerUrl -OutFile "$composerDir\composer.phar" -UseBasicParsing

# Create bat file for Composer
$composerBatContent = @"
@echo off
php "$composerDir\composer.phar" %*
"@
$composerBatContent | Set-Content "$composerDir\composer.bat"

# Add to PATH for current session
$env:Path = "$phpDir;$composerDir;" + $env:Path

Write-Host ""
Write-Host "=== Installation Complete! ===" -ForegroundColor Green
Write-Host ""
Write-Host "PHP installed at: $phpDir" -ForegroundColor Cyan
Write-Host "Composer installed at: $composerDir" -ForegroundColor Cyan
Write-Host ""
Write-Host "Testing installation..." -ForegroundColor Yellow
& "$phpDir\php.exe" --version
Write-Host ""
& "$composerDir\composer.bat" --version
