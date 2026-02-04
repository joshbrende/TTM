# Setup Progress - Almost Complete! 🎉

## ✅ Completed Steps

1. **Packages Installed** ✅
   - Laravel Breeze v2.3.8
   - Spatie Laravel Permission 6.24.0

2. **Breeze Installed** ✅
   - Authentication scaffolding installed
   - Auth routes created (`routes/auth.php`)
   - Auth views created

3. **Spatie Migrations Published** ✅
   - Permission tables migration created
   - Config file published

4. **Routes Updated** ✅
   - Custom LMS routes merged with Breeze routes
   - All course, unit, quiz, and assignment routes active
   - Instructor routes configured

## ⚠️ Next Steps (Requires MySQL Running)

**IMPORTANT:** Make sure WAMP MySQL service is running before proceeding!

### Step 1: Start WAMP MySQL

1. Open WAMP control panel
2. Ensure MySQL service is **green/running**
3. If not, click on MySQL to start it

### Step 2: Run Migrations

Once MySQL is running, execute:

```powershell
cd C:\wamp64\www\TTM\laravel-lms\lms
php artisan migrate
```

This will create:
- Permission tables (roles, permissions, model_has_roles, etc.)
- All existing LMS tables (if not already created)

### Step 3: Seed Roles

```powershell
php artisan db:seed --class=RoleSeeder
```

This creates:
- `admin` role (with all permissions)
- `instructor` role (with course management permissions)
- `student` role
- Various permissions (create courses, edit courses, etc.)

### Step 4: Create Admin User

```powershell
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

### Step 5: Install NPM Packages

```powershell
npm install
npm run build
```

**Note:** If you get npm cache errors, try:
```powershell
npm cache clean --force
npm install
npm run build
```

### Step 6: Start Development Server

```powershell
php artisan serve
```

Visit: **http://localhost:8000**

## 🎯 What You Can Do Now

- ✅ Login/Register (Breeze authentication)
- ✅ View courses listing (`/courses`)
- ✅ View course details (`/courses/{slug}`)
- ✅ Access dashboard (`/dashboard`)
- ✅ Manage profile (`/profile`)

## 📝 Notes

- All custom LMS code is ready
- Authentication is fully set up
- Just need to run migrations and seed data
- NPM packages need to be installed for frontend assets

## 🚀 Quick Start Commands

Once MySQL is running, run these in order:

```powershell
cd C:\wamp64\www\TTM\laravel-lms\lms
php artisan migrate
php artisan db:seed --class=RoleSeeder
php artisan tinker
# (paste user creation code, then exit)
npm install
npm run build
php artisan serve
```

Then visit: **http://localhost:8000**
