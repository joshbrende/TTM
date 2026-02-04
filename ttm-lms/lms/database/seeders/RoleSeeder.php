<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if Spatie Permission is installed
        if (!class_exists(\Spatie\Permission\Models\Role::class)) {
            $this->command->warn('Spatie Laravel Permission is not installed. Skipping role seeding.');
            $this->command->info('Install it with: composer require spatie/laravel-permission');
            return;
        }

        // Create roles
        $admin = Role::create(['name' => 'admin']);
        $instructor = Role::create(['name' => 'instructor']);
        $student = Role::create(['name' => 'student']);

        // Create permissions
        $permissions = [
            'create courses',
            'edit courses',
            'delete courses',
            'publish courses',
            'grade assignments',
            'grade quizzes',
            'manage users',
            'view analytics',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign permissions to roles
        $admin->givePermissionTo(Permission::all());
        
        $instructor->givePermissionTo([
            'create courses',
            'edit courses',
            'publish courses',
            'grade assignments',
            'grade quizzes',
        ]);
    }
}
