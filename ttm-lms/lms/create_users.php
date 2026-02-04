<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

try {
    // Create Admin User
    $admin = User::firstOrCreate(
        ['email' => 'admin@ttm-group.co.za'],
        [
            'name' => 'Admin',
            'password' => bcrypt('password123'),
        ]
    );
    
    if (!$admin->hasRole('admin')) {
        $admin->assignRole('admin');
    }
    
    echo "✅ Admin user created: {$admin->email}\n";
    echo "   Name: {$admin->name}\n";
    echo "   Password: password123\n\n";
    
    // Create Student User
    $student = User::firstOrCreate(
        ['email' => 'student@ttm-group.co.za'],
        [
            'name' => 'Student',
            'password' => bcrypt('password123'),
        ]
    );
    
    if (!$student->hasRole('student')) {
        $student->assignRole('student');
    }
    
    echo "✅ Student user created: {$student->email}\n";
    echo "   Name: {$student->name}\n";
    echo "   Password: password123\n\n";
    
    // Create Facilitator (Instructor) User
    $facilitator = User::firstOrCreate(
        ['email' => 'facilitator@ttm-group.co.za'],
        [
            'name' => 'Facilitator',
            'password' => bcrypt('password123'),
        ]
    );
    
    if (!$facilitator->hasRole('instructor')) {
        $facilitator->assignRole('instructor');
    }
    
    echo "✅ Facilitator user created: {$facilitator->email}\n";
    echo "   Name: {$facilitator->name}\n";
    echo "   Password: password123\n\n";
    
    echo "🎉 All users created successfully!\n";
    echo "\nLogin credentials:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "Admin:      admin@ttm-group.co.za      / password123\n";
    echo "Student:    student@ttm-group.co.za    / password123\n";
    echo "Facilitator: facilitator@ttm-group.co.za / password123\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
