<?php

namespace Database\Seeders;

use App\Models\WorkflowState;
use Illuminate\Database\Seeder;

class WorkflowStateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $states = [
            [
                'code' => 'NEW',
                'name' => 'Mới tạo',
                'description' => 'Hồ sơ vừa được tạo và đang chờ tiếp nhận.',
                'is_initial' => true,
                'is_final' => false,
            ],
            [
                'code' => 'PENDING_REVIEW',
                'name' => 'Chờ xử lý',
                'description' => 'Hồ sơ đã được tiếp nhận và đang chờ nhân viên xử lý.',
                'is_initial' => false,
                'is_final' => false,
            ],
            [
                'code' => 'IN_PROGRESS',
                'name' => 'Đang xử lý',
                'description' => 'Hồ sơ đang được xử lý bởi nhân viên.',
                'is_initial' => false,
                'is_final' => false,
            ],
            [
                'code' => 'APPROVED',
                'name' => 'Đã duyệt',
                'description' => 'Hồ sơ đã hoàn tất và được phê duyệt.',
                'is_initial' => false,
                'is_final' => true,
            ],
            [
                'code' => 'REJECTED',
                'name' => 'Từ chối',
                'description' => 'Hồ sơ bị từ chối hoặc yêu cầu bổ sung thông tin.',
                'is_initial' => false,
                'is_final' => true,
            ],
        ];

        foreach ($states as $state) {
            WorkflowState::firstOrCreate(['code' => $state['code']], $state);
        }
    }
}
