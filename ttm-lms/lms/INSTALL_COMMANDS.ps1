# Laravel LMS Installation Commands for PowerShell
# Run these commands one by one, or copy the entire script

# Step 1: Navigate to project directory
cd C:\wamp64\www\TTM\laravel-lms\lms

# Step 2: Unset proxy variables (if they're causing issues)
$env:HTTP_PROXY = $null
$env:HTTPS_PROXY = $null
$env:http_proxy = $null
$env:https_proxy = $null

# Step 3: Update composer packages (install/update Breeze and Spatie)
Write-Host "Installing/updating Composer packages..." -ForegroundColor Yellow
composer update laravel/breeze spatie/laravel-permission --no-interaction

# Step 4: Regenerate autoloader
Write-Host "Regenerating autoloader..." -ForegroundColor Yellow
composer dump-autoload

# Step 5: Install Breeze (Blade stack)
Write-Host "Installing Laravel Breeze..." -ForegroundColor Yellow
php artisan breeze:install blade --no-interaction

# Step 6: Publish Spatie Permission migrations (if needed)
Write-Host "Publishing Spatie Permission migrations..." -ForegroundColor Yellow
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# Step 7: Run all migrations (including Spatie's)
Write-Host "Running database migrations..." -ForegroundColor Yellow
php artisan migrate

# Step 8: Seed roles and permissions
Write-Host "Seeding roles and permissions..." -ForegroundColor Yellow
php artisan db:seed --class=RoleSeeder

# Step 9: Install NPM packages
Write-Host "Installing NPM packages..." -ForegroundColor Yellow
npm install

# Step 10: Build frontend assets
Write-Host "Building frontend assets..." -ForegroundColor Yellow
npm run build

Write-Host "`nInstallation complete!`n" -ForegroundColor Green
Write-Host "Next steps:" -ForegroundColor Cyan
Write-Host "1. Uncomment auth routes in routes/web.php" -ForegroundColor White
Write-Host "2. Create an admin user using: php artisan tinker" -ForegroundColor White
Write-Host "3. Start the server: php artisan serve" -ForegroundColor White
