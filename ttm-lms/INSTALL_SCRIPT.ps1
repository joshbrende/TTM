# TTM Laravel LMS Installation Script
# Run this script in PowerShell as Administrator

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "TTM Laravel LMS Installation Script" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check if Composer is installed
Write-Host "Checking Composer..." -ForegroundColor Yellow
try {
    $composerVersion = composer --version
    Write-Host "✓ Composer found: $composerVersion" -ForegroundColor Green
} catch {
    Write-Host "✗ Composer not found. Please install Composer first." -ForegroundColor Red
    exit 1
}

# Check if PHP is installed
Write-Host "Checking PHP..." -ForegroundColor Yellow
try {
    $phpVersion = php -v
    Write-Host "✓ PHP found" -ForegroundColor Green
} catch {
    Write-Host "✗ PHP not found. Please install PHP first." -ForegroundColor Red
    exit 1
}

# Navigate to project directory
$projectPath = "C:\wamp64\www\TTM\laravel-lms"
Set-Location $projectPath
Write-Host "Changed to directory: $projectPath" -ForegroundColor Green

# Check if Laravel is installed
if (-Not (Test-Path "vendor")) {
    Write-Host "Laravel not installed. Installing..." -ForegroundColor Yellow
    composer create-project laravel/laravel . --prefer-dist
} else {
    Write-Host "✓ Laravel already installed" -ForegroundColor Green
}

# Install required packages
Write-Host "Installing required packages..." -ForegroundColor Yellow
composer require laravel/breeze spatie/laravel-permission

# Setup environment
if (-Not (Test-Path ".env")) {
    Write-Host "Creating .env file..." -ForegroundColor Yellow
    Copy-Item ".env.example" ".env"
    php artisan key:generate
    Write-Host "✓ .env file created" -ForegroundColor Green
} else {
    Write-Host "✓ .env file already exists" -ForegroundColor Green
}

# Create database
Write-Host "Creating database..." -ForegroundColor Yellow
Write-Host "Please create the database manually in phpMyAdmin:" -ForegroundColor Yellow
Write-Host "  Database name: lms" -ForegroundColor Cyan
Write-Host "  Collation: utf8mb4_unicode_ci" -ForegroundColor Cyan
Write-Host ""
$continue = Read-Host "Press Enter after creating the database to continue..."

# Run migrations
Write-Host "Running migrations..." -ForegroundColor Yellow
php artisan migrate

# Seed roles
Write-Host "Seeding roles..." -ForegroundColor Yellow
php artisan db:seed --class=RoleSeeder

# Install Breeze
Write-Host "Installing Laravel Breeze..." -ForegroundColor Yellow
php artisan breeze:install blade

# Install NPM packages
Write-Host "Installing NPM packages..." -ForegroundColor Yellow
npm install

# Build assets
Write-Host "Building frontend assets..." -ForegroundColor Yellow
npm run dev

# Create storage link
Write-Host "Creating storage link..." -ForegroundColor Yellow
php artisan storage:link

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "Installation Complete!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Yellow
Write-Host "1. Create admin user: php artisan tinker" -ForegroundColor Cyan
Write-Host "   Then run:" -ForegroundColor Cyan
Write-Host "   `$user = \App\Models\User::create([' -ForegroundColor Cyan
Write-Host "       'name' => 'Admin'," -ForegroundColor Cyan
Write-Host "       'email' => 'admin@ttm-group.co.za'," -ForegroundColor Cyan
Write-Host "       'password' => bcrypt('password123')," -ForegroundColor Cyan
Write-Host "   ]);" -ForegroundColor Cyan
Write-Host "   `$user->assignRole('admin');" -ForegroundColor Cyan
Write-Host ""
Write-Host "2. Copy assets folder:" -ForegroundColor Cyan
Write-Host "   xcopy /E /I ..\assets public\assets" -ForegroundColor Cyan
Write-Host ""
Write-Host "3. Start server: php artisan serve" -ForegroundColor Cyan
Write-Host ""
Write-Host "4. Visit: http://localhost:8000" -ForegroundColor Cyan
Write-Host ""
