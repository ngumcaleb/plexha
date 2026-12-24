<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view admin dashboard',
            'moderate businesses',
            'moderate listings',
            'moderate reports',
            'manage categories',
            'feature listings',
            'manage users',
            'manage settings',
            'manage notification templates',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $superAdmin = Role::findOrCreate('Super Admin', 'web');
        $superAdmin->syncPermissions($permissions);

        $moderator = Role::findOrCreate('Content Moderator', 'web');
        $moderator->syncPermissions([
            'view admin dashboard',
            'moderate businesses',
            'moderate listings',
            'moderate reports',
            'manage categories',
            'feature listings',
        ]);

        $email = env('PLEXA_ADMIN_EMAIL');
        $password = env('PLEXA_ADMIN_PASSWORD');

        if ($email && $password) {
            $admin = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => env('PLEXA_ADMIN_NAME', 'Plexa Administrator'),
                    'password' => Hash::make($password),
                    'role' => UserRole::Admin,
                    'status' => UserStatus::Active,
                    'email_verified_at' => now(),
                ]
            );
            $admin->assignRole($superAdmin);
        }
    }
}
