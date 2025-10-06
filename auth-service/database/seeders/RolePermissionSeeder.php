<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Create permissions first
        $permissions = [
            'manage users',
            'view dashboard',
            'manage students', 
            'view students',
            'create students',
            'edit students',
            'delete students',
            'manage staff',
            'view staff',
            'manage classes',
            'view reports',
            'manage settings'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $staffRole = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $teacherRole = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
        $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

        // Assign permissions to roles
        $adminRole->givePermissionTo(Permission::all()); // Admin gets all permissions
        
        $staffRole->givePermissionTo([
            'view dashboard',
            'manage students',
            'view students', 
            'create students',
            'edit students',
            'view staff',
            'manage classes'
        ]);

        $teacherRole->givePermissionTo([
            'view dashboard',
            'view students',
            'view reports'
        ]);

        $studentRole->givePermissionTo([
            'view dashboard'
        ]);

        echo "Roles and permissions created and assigned successfully!\n";
    }
}