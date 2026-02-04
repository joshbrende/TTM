# Installation Guide - Manual Steps

Due to network/connection issues with Composer, please follow these manual steps:

## Option 1: Install Laravel Manually (Recommended)

### Step 1: Download Laravel
1. Visit: https://github.com/laravel/laravel/archive/refs/heads/11.x.zip
2. Extract the ZIP file
3. Copy all files from the extracted folder to `C:\wamp64\www\TTM\laravel-lms\`
4. **IMPORTANT**: Don't overwrite these existing files:
   - `app/Models/` (keep our models)
   - `app/Http/Controllers/` (keep our controllers)
   - `database/migrations/` (keep our migrations)
   - `database/seeders/` (keep our seeders)
   - `resources/views/` (keep our views)
   - `routes/web.php` (keep our routes)
   - `composer.json` (use the one we created)

### Step 2: Install Dependencies
```bash
cd C:\wamp64\www\TTM\laravel-lms
composer install --no-interaction
```

### Step 3: Install Packages
```bash
composer require laravel/breeze spatie/laravel-permission
```

### Step 4: Setup Environment
```bash
copy .env.example .env
php artisan key:generate
```

### Step 5: Create Database
Open phpMyAdmin (http://localhost/phpmyadmin) and create:
- Database name: `lms`
- Collation: `utf8mb4_unicode_ci`

### Step 6: Run Migrations
```bash
php artisan migrate
```

### Step 7: Seed Roles
```bash
php artisan db:seed --class=RoleSeeder
```

### Step 8: Install Breeze
```bash
php artisan breeze:install blade
npm install
npm run dev
```

### Step 9: Create Admin User
```bash
php artisan tinker
```
Then paste:
```php
$user = \App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@ttm-group.co.za',
    'password' => bcrypt('password123'),
]);
$user->assignRole('admin');
exit
```

### Step 10: Copy Assets
```bash
xcopy /E /I ..\assets public\assets
```

### Step 11: Update Asset Paths
Edit `resources/views/layouts/app.blade.php`:
- Change all `../assets` to `assets`

### Step 12: Start Server
```bash
php artisan serve
```

Visit: http://localhost:8000

## Option 2: Use Laravel Installer

If you have Laravel installer globally:

```bash
# Install Laravel installer (if not installed)
composer global require laravel/installer

# Create new Laravel project in temp location
cd C:\wamp64\www\TTM
composer create-project laravel/laravel laravel-lms-temp

# Copy Laravel core files to our project
xcopy /E /I laravel-lms-temp\* laravel-lms\ /EXCLUDE:exclude.txt

# Then follow steps 2-12 from Option 1
```

## Option 3: Fix Composer Network Issue

If you want to fix the Composer connection issue:

1. Check if you're behind a proxy
2. Configure Composer proxy settings:
   ```bash
   composer config -g http-proxy http://proxy.example.com:8080
   ```
3. Or disable proxy:
   ```bash
   composer config -g http-proxy false
   ```
4. Try installing again

## Quick Check Commands

After installation, verify:

```bash
# Check Laravel version
php artisan --version

# Check routes
php artisan route:list

# Check database connection
php artisan tinker
# Then: DB::connection()->getPdo();
```

## Troubleshooting

### "Class not found" errors
- Run: `composer dump-autoload`

### "Route not found"
- Run: `php artisan route:clear`
- Run: `php artisan config:clear`

### "Database connection failed"
- Check WAMP MySQL is running
- Verify database `lms` exists
- Check `.env` file credentials

### Assets not loading
- Verify assets copied to `public/assets`
- Check paths in `app.blade.php`
- Clear browser cache

## Next Steps After Installation

1. Test login with admin credentials
2. Create a test course
3. Test enrollment
4. Test learning interface
5. Import your markdown courses
