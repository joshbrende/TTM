# Quick Fix for Composer Network Issue

## The Problem
Composer can't connect to packagist.org. Error: "Failed to connect to 127.0.0.1 port 9"

## Quick Fixes (Try in Order)

### Fix 1: Remove Proxy Settings
```bash
composer config -g --unset http-proxy
composer config -g --unset https-proxy
composer install
```

### Fix 2: Use Chinese Mirror (Often Faster)
```bash
composer config -g repo.packagist composer https://packagist.phpcomposer.com
composer install
```

### Fix 3: Disable Cache
```bash
composer install --no-cache
```

### Fix 4: Check Internet Connection
```bash
# Test connection
ping packagist.org

# Test HTTPS
curl https://packagist.org
```

### Fix 5: Configure Correct Proxy (If Behind Proxy)
```bash
# Find your proxy settings (check Windows proxy settings)
composer config -g http-proxy http://your-proxy-server:port
composer config -g https-proxy http://your-proxy-server:port
```

### Fix 6: Use Composer from WAMP PHP
Sometimes the system PHP has different network settings:

```bash
# Use WAMP's PHP directly
C:\wamp64\bin\php\php8.2.26\php.exe C:\path\to\composer.phar install
```

### Fix 7: Manual Download (Last Resort)

1. Download Laravel ZIP: https://github.com/laravel/laravel/archive/refs/heads/11.x.zip
2. Extract to `C:\wamp64\www\TTM\laravel-temp\`
3. Copy files to `laravel-lms\` (keep our custom files)
4. Download packages manually or use `composer install` after fixing network

## After Fix Works

Once `composer install` works:

```bash
# Install packages
composer require laravel/breeze spatie/laravel-permission

# Setup
copy .env.example .env
php artisan key:generate

# Database (create in phpMyAdmin: name="lms")
php artisan migrate
php artisan db:seed --class=RoleSeeder

# Breeze
php artisan breeze:install blade
npm install && npm run dev

# Admin user
php artisan tinker
# Then: (see CREATE_ADMIN_USER.md)

# Assets
xcopy /E /I ..\assets public\assets

# Start
php artisan serve
```

## Check if Fixed

```bash
# Test Composer connection
composer search laravel/framework

# If this works, you're good to go!
```

Try these fixes in order. Usually Fix 1 or Fix 2 resolves the issue.
