# Manual Package Extraction Guide

## Current Situation

Composer is successfully downloading packages but Windows file locking is preventing extraction. The packages are cached and ready to install.

## Option 1: Wait and Retry (Simplest)

The file locks are usually temporary. Try this:

1. **Wait 5-10 minutes** (allows antivirus/Windows Search to finish scanning)
2. **Close Cursor/VS Code** (they may be locking files)
3. **Run in a NEW PowerShell window** (not in Cursor's terminal):

```powershell
cd C:\wamp64\www\TTM\laravel-lms\lms
$env:HTTP_PROXY = $null
$env:HTTPS_PROXY = $null
$env:http_proxy = $null
$env:https_proxy = $null
composer install --no-interaction
```

## Option 2: Exclude Vendor from Antivirus

1. Open your antivirus settings
2. Add exclusion: `C:\wamp64\www\TTM\laravel-lms\lms\vendor`
3. Retry installation

## Option 3: Use Git/SSH Instead of ZIP

Try installing with `--prefer-source` which clones from Git instead of extracting ZIPs:

```powershell
cd C:\wamp64\www\TTM\laravel-lms\lms
$env:HTTP_PROXY = $null
$env:HTTPS_PROXY = $null
$env:http_proxy = $null
$env:https_proxy = $null
composer install --prefer-source --no-interaction
```

**Note:** This requires Git to be installed on your system.

## Option 4: Manual Extraction from Cache

If packages are in Composer cache, you can manually extract them:

1. **Find the cache location:**
   ```powershell
   composer config cache-dir
   ```

2. **Locate the packages:**
   - Breeze: `C:\Users\joshs\AppData\Local\Composer\files\laravel\breeze\`
   - Spatie: `C:\Users\joshs\AppData\Local\Composer\files\spatie\laravel-permission\`

3. **Extract manually:**
   - Find the ZIP files in the cache
   - Extract them to:
     - `vendor\laravel\breeze\`
     - `vendor\spatie\laravel-permission\`

4. **Regenerate autoloader:**
   ```powershell
   composer dump-autoload
   ```

## Option 5: Restart and Retry

Sometimes a system restart clears all file locks:

1. **Save all work**
2. **Restart your computer**
3. **Open PowerShell as Administrator**
4. **Navigate to project and retry:**
   ```powershell
   cd C:\wamp64\www\TTM\laravel-lms\lms
   $env:HTTP_PROXY = $null
   $env:HTTPS_PROXY = $null
   composer install --no-interaction
   ```

## Option 6: Use Different Installation Method

Try installing packages one at a time with delays:

```powershell
cd C:\wamp64\www\TTM\laravel-lms\lms
$env:HTTP_PROXY = $null
$env:HTTPS_PROXY = $null

# Install Breeze first
composer require laravel/breeze --no-interaction
Start-Sleep -Seconds 30

# Then Spatie
composer require spatie/laravel-permission --no-interaction
```

## Verification

After installation, verify packages are installed:

```powershell
# Check if files exist
Test-Path vendor\laravel\breeze\src\Console\Commands\InstallCommand.php
Test-Path vendor\spatie\laravel-permission\src\Models\Role.php

# Check if classes are available
php -r "require 'vendor/autoload.php'; var_dump(class_exists('Spatie\Permission\Models\Role'));"
```

## Next Steps After Successful Installation

Once packages are installed:

1. **Install Breeze:**
   ```powershell
   php artisan breeze:install blade --no-interaction
   ```

2. **Publish Spatie migrations:**
   ```powershell
   php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
   php artisan migrate
   ```

3. **Seed roles:**
   ```powershell
   php artisan db:seed --class=RoleSeeder
   ```

4. **Install NPM packages:**
   ```powershell
   npm install
   npm run build
   ```

5. **Uncomment auth routes** in `routes/web.php`:
   ```php
   require __DIR__.'/auth.php';
   ```

## Troubleshooting

If installation still fails:

1. **Check file permissions** - Ensure you have write access to `vendor/`
2. **Check disk space** - Ensure you have enough free space
3. **Check antivirus logs** - See if it's blocking the operation
4. **Try running as Administrator** - May help with permission issues
