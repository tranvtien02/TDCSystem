<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'code' => 'ADMIN',
                'description' => 'Quản trị hệ thống',
            ],
            [
                'name' => 'Thư ký',
                'code' => 'SECRETARY',
                'description' => 'Tiếp nhận và phân công hồ sơ',
            ],
            [
                'name' => 'Nhân viên',
                'code' => 'STAFF',
                'description' => 'Xử lý hồ sơ được phân công',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['code' => $role['code']], $role);
        }
    }
}
