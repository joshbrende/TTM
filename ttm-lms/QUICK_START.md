# Quick Start Guide - TTM Laravel LMS

## Database Configuration

Your database is already configured:
- **Host**: 127.0.0.1 (localhost)
- **Database**: lms
- **Username**: root
- **Password**: (empty)

## Step 1: Install Laravel (if not done)

```bash
composer create-project laravel/laravel .
```

Or if Laravel is already installed, just ensure you're in the project directory.

## Step 2: Install Required Packages

```bash
composer require laravel/breeze spatie/laravel-permission
```

## Step 3: Set Up Environment

Copy `.env.example` to `.env`:

```bash
cp .env.example .env
php artisan key:generate
```

The `.env` file already has the correct database settings:
```env
DB_DATABASE=lms
DB_USERNAME=root
DB_PASSWORD=
```

## Step 4: Create Database

In MySQL (phpMyAdmin or command line):

```sql
CREATE DATABASE IF NOT EXISTS lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Step 5: Run Migrations

```bash
php artisan migrate
```

## Step 6: Install Breeze (Authentication)

```bash
php artisan breeze:install blade
npm install && npm run dev
```

## Step 7: Set Up Roles

Create `database/seeders/RoleSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'instructor']);
        Role::create(['name' => 'student']);
    }
}
```

Run seeder:
```bash
php artisan db:seed --class=RoleSeeder
```

## Step 8: Link Assets

Since your assets are in the parent directory, create a symbolic link or copy:

**Option A: Symbolic Link (Windows)**
```bash
mklink /D public\assets ..\assets
```

**Option B: Copy Assets**
```bash
xcopy /E /I ..\assets public\assets
```

Or manually copy the `assets` folder from `C:\wamp64\www\TTM\assets` to `C:\wamp64\www\TTM\laravel-lms\public\assets`

## Step 9: Update Asset Paths

The views use `../assets` to reference the parent directory. If you copied assets to `public/assets`, update the layout file paths from:
```php
{{ asset('../assets/...') }}
```
to:
```php
{{ asset('assets/...') }}
```

## Step 10: Create Admin User

```bash
php artisan tinker
```

```php
$user = \App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@ttm-group.co.za',
    'password' => bcrypt('password'),
]);
$user->assignRole('admin');
exit
```

## Step 11: Start Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Step 12: Test

1. Login with admin credentials
2. Create a test course
3. Enroll as a student
4. Test the learning interface

## Troubleshooting

### Assets Not Loading
- Check asset paths in `resources/views/layouts/app.blade.php`
- Ensure assets folder exists in correct location
- Clear browser cache

### Database Connection Error
- Verify WAMP MySQL is running
- Check database name is `lms`
- Verify username is `root` and password is empty

### Migration Errors
- Drop and recreate database if needed
- Run `php artisan migrate:fresh` (WARNING: deletes all data)

### Permission Errors
- Check `storage/` and `bootstrap/cache/` permissions
- Run `php artisan storage:link`

## Next Steps

1. Create your first course
2. Add units and content
3. Create quizzes
4. Set up assignments
5. Import your markdown course content

## File Structure

```
laravel-lms/
├── app/
│   ├── Http/Controllers/ ✅
│   ├── Models/ ✅
│   └── Http/Middleware/ ✅
├── database/migrations/ ✅
├── resources/views/ ✅
│   ├── layouts/app.blade.php ✅
│   └── courses/ ✅
├── routes/web.php ✅
└── .env (configured) ✅
```

Everything is ready to go! 🚀
