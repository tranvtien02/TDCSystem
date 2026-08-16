<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rolePermissions = [
            'ADMIN' => ['role.manage', 'permission.manage', 'document.view', 'document.create', 'document.update', 'document.approve'],
            'SECRETARY' => ['document.view', 'document.create', 'document.update'],
            'STAFF' => ['document.view', 'document.update'],
        ];

        foreach ($rolePermissions as $roleCode => $permissionCodes) {
            $role = Role::where('code', $roleCode)->first();

            if (! $role) {
                continue;
            }

            $permissions = Permission::whereIn('code', $permissionCodes)->pluck('id')->toArray();

            $role->permissions()->syncWithoutDetaching($permissions);
        }
    }
}
