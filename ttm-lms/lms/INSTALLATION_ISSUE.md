# Installation Issue - File Locking

## Current Status

✅ **Packages are downloading successfully** (100% complete)  
❌ **File extraction blocked** by Windows file locking (antivirus/Windows Search Indexer)

## What's Happening

Composer is successfully downloading:
- `laravel/breeze` v2.3.8
- `spatie/laravel-permission` v6.24.0

But Windows is preventing the files from being extracted to the `vendor/` directory due to file locking.

## Solutions (Try in Order)

### Solution 1: Wait and Retry (Easiest)

The file locks are usually temporary. Wait 2-3 minutes, then run:

```powershell
cd C:\wamp64\www\TTM\laravel-lms\lms
$env:HTTP_PROXY = $null
$env:HTTPS_PROXY = $null
$env:http_proxy = $null
$env:https_proxy = $null
composer install --no-interaction
```

### Solution 2: Exclude Vendor Directory from Antivirus

1. Open your antivirus settings
2. Add exclusion for: `C:\wamp64\www\TTM\laravel-lms\lms\vendor`
3. Retry the installation

### Solution 3: Temporarily Disable Windows Search Indexer

1. Open Services (Win+R, type `services.msc`)
2. Find "Windows Search"
3. Right-click → Stop
4. Retry installation
5. Start the service again after installation

### Solution 4: Close All Programs

1. Close your IDE/editor (Cursor/VS Code)
2. Close any file explorers with the project open
3. Close any terminals
4. Retry installation

### Solution 5: Restart Computer

Sometimes a restart clears all file locks:
1. Restart your computer
2. Open PowerShell as Administrator
3. Navigate to project and retry

### Solution 6: Manual Package Extraction

If all else fails:

1. The packages are downloaded to Composer's cache
2. You can manually extract them from:
   - `C:\Users\joshs\AppData\Local\Composer\files\laravel\breeze\`
   - `C:\Users\joshs\AppData\Local\Composer\files\spatie\laravel-permission\`
3. Copy the contents to `vendor/` directory

## Verify Installation

After installation succeeds, verify with:

```powershell
# Check if packages exist
Test-Path vendor\laravel\breeze
Test-Path vendor\spatie\laravel-permission

# Check if classes are available
php -r "require 'vendor/autoload.php'; var_dump(class_exists('Spatie\Permission\Models\Role'));"

# Try Breeze command
php artisan breeze:install blade --no-interaction
```

## Next Steps After Installation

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

## Current Error Message

```
Could not delete C:\wamp64\www\TTM\laravel-lms\lms\vendor/laravel/breeze:
This can be due to an antivirus or the Windows Search Indexer locking the file while they are analyzed
```

This is a **Windows environment issue**, not a code or Composer issue. The packages are ready to install once the file locks are cleared.
