<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Nguyễn Huy Hoàng',
                'username' => 'admin',
                'email' => 'admin@tdc.edu.vn',
                'password' => Hash::make('123'),
            ],
            [
                'name' => 'Nguyễn Huy Hoàng',
                'username' => 'thuky',
                'email' => 'thuky@tdc.edu.vn',
                'password' => Hash::make('123'),
            ],
            [
                'name' => 'Nguyễn Huy Hoàng',
                'username' => 'nhanvien',
                'email' => 'nhanvien@tdc.edu.vn',
                'password' => Hash::make('123'),
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }
}
