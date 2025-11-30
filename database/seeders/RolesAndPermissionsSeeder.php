<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'manage-users',
            'manage-roles',
            'crud-projects',
            'view-projects',
        ];
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $adminRole = Role::findOrCreate('admin');
        $managerRole = Role::findOrCreate('project-manager');
        $userRole = Role::findOrCreate('user');

        $adminRole->syncPermissions(Permission::all());
        $managerRole->givePermissionTo('crud-projects');
        $managerRole->givePermissionTo('view-projects');
        $userRole->givePermissionTo('view-projects');

        $adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('12345678'),
            'email_verified_at' => now(),
        ]);
        $adminUser->assignRole($adminRole);

    }
}
