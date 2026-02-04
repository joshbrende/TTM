# Laravel LMS Setup Instructions

## Prerequisites

- PHP 8.1 or higher
- Composer
- MySQL/MariaDB
- Node.js and NPM (for frontend assets)

## Step 1: Install Laravel

If you don't have Laravel installed globally:

```bash
composer global require laravel/installer
```

Create a new Laravel project:

```bash
composer create-project laravel/laravel laravel-lms
cd laravel-lms
```

## Step 2: Install Required Packages

```bash
# Authentication
composer require laravel/breeze --dev

# Role & Permissions
composer require spatie/laravel-permission

# Optional: For file uploads
composer require league/flysystem-aws-s3-v3

# Optional: For PDF generation (certificates)
composer require barryvdh/laravel-dompdf
```

## Step 3: Install Breeze (Authentication)

```bash
php artisan breeze:install blade
npm install && npm run dev
```

## Step 4: Configure Environment

Copy `.env.example` to `.env`:

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` file:

```env
APP_NAME="TTM LMS"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ttm_lms
DB_USERNAME=root
DB_PASSWORD=
```

## Step 5: Create Database

In MySQL:

```sql
CREATE DATABASE ttm_lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Step 6: Run Migrations

```bash
php artisan migrate
```

## Step 7: Set Up Roles and Permissions

Create a seeder for roles:

```bash
php artisan make:seeder RoleSeeder
```

Edit `database/seeders/RoleSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $admin = Role::create(['name' => 'admin']);
        $instructor = Role::create(['name' => 'instructor']);
        $student = Role::create(['name' => 'student']);

        // Create permissions
        Permission::create(['name' => 'create courses']);
        Permission::create(['name' => 'edit courses']);
        Permission::create(['name' => 'delete courses']);
        Permission::create(['name' => 'grade assignments']);
        Permission::create(['name' => 'grade quizzes']);

        // Assign permissions
        $admin->givePermissionTo(Permission::all());
        $instructor->givePermissionTo(['create courses', 'edit courses', 'grade assignments', 'grade quizzes']);
    }
}
```

Run seeder:

```bash
php artisan db:seed --class=RoleSeeder
```

## Step 8: Register Middleware

Edit `app/Http/Kernel.php`:

```php
protected $routeMiddleware = [
    // ... existing middleware
    'enrolled' => \App\Http\Middleware\EnrolledInCourse::class,
    'instructor' => \App\Http\Middleware\IsInstructor::class,
];
```

## Step 9: Update User Model

Edit `app/Models/User.php`:

```php
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
    // ... rest of the model
}
```

## Step 10: Create Storage Links

```bash
php artisan storage:link
```

## Step 11: Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Step 12: Create Admin User

Create a seeder or use tinker:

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
```

## Integration with Existing TTM Site

### Option 1: Subdirectory Setup

Install Laravel in `C:\wamp64\www\TTM\lms\`

Update `.env`:
```env
APP_URL=http://localhost/TTM/lms
```

Configure Apache virtual host or use Laravel's built-in server.

### Option 2: API Integration

Keep HTML site at `/TTM/` and use Laravel as API backend.

Enable API routes in `routes/api.php` and consume from HTML site via JavaScript.

## File Structure

After setup, your structure should be:

```
laravel-lms/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── courses/
│       ├── units/
│       ├── quizzes/
│       └── assignments/
├── routes/
│   ├── web.php
│   └── api.php
└── public/
```

## Next Steps

1. Create Blade views for courses, units, quizzes
2. Implement file upload for assignments
3. Add certificate generation
4. Set up payment integration (if needed)
5. Create admin dashboard
6. Add course import functionality for your markdown files

## Troubleshooting

### Migration Errors
- Ensure database exists and credentials are correct
- Run `php artisan migrate:fresh` to reset (WARNING: deletes all data)

### Permission Errors
- Check file permissions on `storage/` and `bootstrap/cache/`
- Run `chmod -R 775 storage bootstrap/cache` (Linux/Mac)

### Route Not Found
- Run `php artisan route:clear`
- Run `php artisan config:clear`

## Support

For Laravel-specific issues:
- Laravel Documentation: https://laravel.com/docs
- Laravel Forums: https://laracasts.com/discuss

For TTM-specific customization:
- Review existing HTML site structure
- Maintain consistency with existing branding
