<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\WorkflowState;
use App\Models\WorkflowTransition;
use Illuminate\Database\Seeder;

class WorkflowTransitionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $states = WorkflowState::pluck('id', 'code');
        $roles = Role::pluck('id', 'code');

        $transitions = [
            [
                'from_state_code' => 'NEW',
                'to_state_code' => 'PENDING_REVIEW',
                'role_code' => 'SECRETARY',
                'action' => 'Tiếp nhận',
                'description' => 'Thư ký tiếp nhận hồ sơ mới.',
            ],
            [
                'from_state_code' => 'PENDING_REVIEW',
                'to_state_code' => 'IN_PROGRESS',
                'role_code' => 'STAFF',
                'action' => 'Nhận xử lý',
                'description' => 'Nhân viên bắt đầu xử lý hồ sơ.',
            ],
            [
                'from_state_code' => 'IN_PROGRESS',
                'to_state_code' => 'APPROVED',
                'role_code' => 'STAFF',
                'action' => 'Duyệt',
                'description' => 'Nhân viên phê duyệt hồ sơ.',
            ],
            [
                'from_state_code' => 'IN_PROGRESS',
                'to_state_code' => 'REJECTED',
                'role_code' => 'SECRETARY',
                'action' => 'Từ chối',
                'description' => 'Thư ký từ chối hồ sơ hoặc yêu cầu bổ sung thông tin.',
            ],
        ];

        foreach ($transitions as $transition) {
            $fromStateId = $states[$transition['from_state_code']] ?? null;
            $toStateId = $states[$transition['to_state_code']] ?? null;
            $roleId = $roles[$transition['role_code']] ?? null;

            if (! $fromStateId || ! $toStateId || ! $roleId) {
                continue;
            }

            WorkflowTransition::firstOrCreate(
                [
                    'from_state_id' => $fromStateId,
                    'to_state_id' => $toStateId,
                    'role_id' => $roleId,
                ],
                [
                    'action' => $transition['action'],
                    'description' => $transition['description'],
                ]
            );
        }
    }
}
