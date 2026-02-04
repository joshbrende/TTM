# Final Setup Instructions

## ✅ What's Been Created

### Complete Laravel LMS Structure:
- ✅ 10 Database migrations (courses, units, quizzes, assignments, etc.)
- ✅ 10 Eloquent models with relationships
- ✅ 4 Controllers (Course, Unit, Quiz, Assignment)
- ✅ 2 Middleware (EnrolledInCourse, IsInstructor)
- ✅ Blade views with TTM styling
- ✅ Routes configured
- ✅ Database config (lms, root, no password)

## 🚀 Quick Setup Steps

### 1. Install Laravel (if needed)
```bash
cd C:\wamp64\www\TTM\laravel-lms
composer create-project laravel/laravel .
```

### 2. Install Packages
```bash
composer require laravel/breeze spatie/laravel-permission
```

### 3. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` - already configured:
```env
DB_DATABASE=lms
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Create Database
Open phpMyAdmin or MySQL:
```sql
CREATE DATABASE IF NOT EXISTS lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run Migrations
```bash
php artisan migrate
```

### 6. Install Breeze
```bash
php artisan breeze:install blade
npm install && npm run dev
```

### 7. Set Up Roles
Create `database/seeders/RoleSeeder.php`:
```php
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder {
    public function run(): void {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'instructor']);
        Role::create(['name' => 'student']);
    }
}
```

Run:
```bash
php artisan db:seed --class=RoleSeeder
```

### 8. Link Assets

**Option A: Copy assets folder**
```bash
xcopy /E /I ..\assets public\assets
```

**Option B: Update asset paths in views**
Change `../assets` to `assets` in:
- `resources/views/layouts/app.blade.php`

### 9. Update User Model
Edit `app/Models/User.php`:
```php
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable {
    use HasRoles;
    // ... rest
}
```

### 10. Create Admin User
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

### 11. Start Server
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 📁 File Locations

All files are in: `C:\wamp64\www\TTM\laravel-lms\`

### Key Files:
- Migrations: `database/migrations/`
- Models: `app/Models/`
- Controllers: `app/Http/Controllers/`
- Views: `resources/views/`
- Routes: `routes/web.php`
- Middleware: `app/Http/Middleware/`

## 🎨 Styling

The views use your existing TTM website styling:
- Same CSS files (theme.css, helper.css)
- Same JavaScript libraries (GSAP, Swiper, etc.)
- Same fonts (Poppins, Big Shoulders Display)
- Same layout structure

## 🔧 Next Steps

1. **Test the system:**
   - Login as admin
   - Create a test course
   - Add units
   - Create a quiz
   - Test enrollment

2. **Import your courses:**
   - Convert markdown files to courses
   - Add content to units
   - Set up quizzes

3. **Customize:**
   - Add more views as needed
   - Customize styling
   - Add features

## ⚠️ Important Notes

- Assets path: Update if you copy assets to `public/assets/`
- Storage: Run `php artisan storage:link` for file uploads
- Permissions: Ensure `storage/` and `bootstrap/cache/` are writable

## 🐛 Troubleshooting

**Assets not loading?**
- Check paths in `app.blade.php`
- Ensure assets folder exists
- Clear browser cache

**Database errors?**
- Verify WAMP MySQL is running
- Check database name is `lms`
- Verify credentials in `.env`

**Routes not working?**
- Run `php artisan route:clear`
- Check middleware registration in `bootstrap/app.php`

## 📚 Documentation

- `README.md` - Project overview
- `SETUP_INSTRUCTIONS.md` - Detailed setup
- `QUICK_START.md` - Quick reference
- `LARAVEL_VS_WPLMS.md` - Feature comparison

Everything is ready! 🎉
