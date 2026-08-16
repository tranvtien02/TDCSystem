<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'Quản lý vai trò',
                'code' => 'role.manage',
                'description' => 'Quản lý vai trò trong hệ thống.',
            ],
            [
                'name' => 'Quản lý quyền',
                'code' => 'permission.manage',
                'description' => 'Quản lý các quyền hệ thống.',
            ],
            [
                'name' => 'Xem hồ sơ',
                'code' => 'document.view',
                'description' => 'Xem danh sách và chi tiết hồ sơ.',
            ],
            [
                'name' => 'Tạo hồ sơ',
                'code' => 'document.create',
                'description' => 'Tạo hồ sơ mới.',
            ],
            [
                'name' => 'Cập nhật hồ sơ',
                'code' => 'document.update',
                'description' => 'Chỉnh sửa thông tin hồ sơ.',
            ],
            [
                'name' => 'Duyệt hồ sơ',
                'code' => 'document.approve',
                'description' => 'Phê duyệt hoặc từ chối hồ sơ.',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['code' => $permission['code']], $permission);
        }
    }
}
