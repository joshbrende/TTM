# Setup Commands - Run These in Order

## Prerequisites Check
Make sure you have:
- PHP 8.1+ installed
- Composer installed
- Node.js and NPM installed
- WAMP running with MySQL

## Step 1: Navigate to Project Directory
```bash
cd C:\wamp64\www\TTM\laravel-lms
```

## Step 2: Install Laravel (if not already installed)
```bash
composer create-project laravel/laravel . --prefer-dist
```

**OR** if Laravel is already installed, just ensure you're in the right directory.

## Step 3: Install Required Packages
```bash
composer require laravel/breeze spatie/laravel-permission
```

## Step 4: Configure Environment
```bash
copy .env.example .env
php artisan key:generate
```

## Step 5: Verify Database Configuration
Open `.env` and ensure:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lms
DB_USERNAME=root
DB_PASSWORD=
```

## Step 6: Create Database
Open phpMyAdmin (http://localhost/phpmyadmin) and run:
```sql
CREATE DATABASE IF NOT EXISTS lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**OR** use MySQL command line:
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

## Step 7: Run Migrations
```bash
php artisan migrate
```

## Step 8: Seed Roles
```bash
php artisan db:seed --class=RoleSeeder
```

## Step 9: Install Laravel Breeze
```bash
php artisan breeze:install blade
```

## Step 10: Install NPM Dependencies
```bash
npm install
```

## Step 11: Build Frontend Assets
```bash
npm run dev
```

**OR** for production:
```bash
npm run build
```

## Step 12: Create Storage Link
```bash
php artisan storage:link
```

## Step 13: Create Admin User
```bash
php artisan tinker
```

Then in tinker, run:
```php
$user = \App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@ttm-group.co.za',
    'password' => bcrypt('password123'),
]);
$user->assignRole('admin');
exit
```

## Step 14: Copy Assets (Choose One Option)

### Option A: Copy assets to public folder
```bash
xcopy /E /I ..\assets public\assets
```

Then update `resources/views/layouts/app.blade.php`:
- Change `../assets` to `assets` in all asset() calls

### Option B: Keep assets in parent directory (current setup)
No changes needed - paths already use `../assets`

## Step 15: Start Development Server
```bash
php artisan serve
```

## Step 16: Test the System
1. Visit: http://localhost:8000
2. Click "Register" and create a test student account
3. Login as admin (admin@ttm-group.co.za / password123)
4. Create a test course
5. Test enrollment

## Troubleshooting Commands

### Clear all caches
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Reset database (WARNING: deletes all data)
```bash
php artisan migrate:fresh
php artisan db:seed --class=RoleSeeder
```

### Check routes
```bash
php artisan route:list
```

### Check database connection
```bash
php artisan tinker
```
Then:
```php
\DB::connection()->getPdo();
exit
```

## Next Steps After Setup

1. **Create Your First Course:**
   - Login as admin or instructor
   - Navigate to instructor dashboard (when created)
   - Create a course

2. **Add Content:**
   - Add units to the course
   - Create quizzes
   - Set up assignments

3. **Import Your Markdown Courses:**
   - Convert markdown files to courses
   - Use the course creation interface

4. **Customize:**
   - Add more views as needed
   - Customize styling
   - Add features

## Quick Test Checklist

- [ ] Can access homepage
- [ ] Can register new user
- [ ] Can login
- [ ] Can see courses page (even if empty)
- [ ] Admin user created successfully
- [ ] Roles seeded correctly
- [ ] Assets loading correctly

## Success Indicators

✅ No errors when running `php artisan migrate`
✅ Can login with admin credentials
✅ Can see courses page
✅ Assets (CSS/JS) loading correctly
✅ No 404 errors on routes

If all these work, your setup is complete! 🎉
