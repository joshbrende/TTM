# Create Admin User

After running migrations and seeding, create an admin user using one of these methods:

## Method 1: Using Tinker (Recommended)

```bash
php artisan tinker
```

Then paste this code:

```php
$user = \App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@ttm-group.co.za',
    'password' => bcrypt('password123'),
]);
$user->assignRole('admin');
exit
```

## Method 2: Using Seeder

Create `database/seeders/AdminUserSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin@ttm-group.co.za',
            'password' => bcrypt('password123'),
        ]);
        
        $user->assignRole('admin');
    }
}
```

Then run:
```bash
php artisan db:seed --class=AdminUserSeeder
```

## Method 3: Using Artisan Command

Create `app/Console/Commands/CreateAdmin.php`:

```php
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CreateAdmin extends Command
{
    protected $signature = 'user:create-admin';
    protected $description = 'Create an admin user';

    public function handle()
    {
        $name = $this->ask('Name');
        $email = $this->ask('Email');
        $password = $this->secret('Password');

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => bcrypt($password),
        ]);

        $user->assignRole('admin');

        $this->info('Admin user created successfully!');
    }
}
```

Then run:
```bash
php artisan user:create-admin
```

## Default Admin Credentials

After creating the admin user:
- **Email**: admin@ttm-group.co.za
- **Password**: password123

**⚠️ IMPORTANT**: Change the password after first login!

## Test Login

1. Start server: `php artisan serve`
2. Visit: http://localhost:8000/login
3. Login with admin credentials
4. You should see admin options in the menu
