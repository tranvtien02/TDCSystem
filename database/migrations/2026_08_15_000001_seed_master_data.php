<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('roles')) {
            DB::table('roles')->insertOrIgnore([
                ['name' => 'Admin', 'code' => 'ADMIN', 'description' => 'Quản trị hệ thống'],
                ['name' => 'Thư ký', 'code' => 'SECRETARY', 'description' => 'Tiếp nhận và phân công hồ sơ'],
                ['name' => 'Nhân viên', 'code' => 'STAFF', 'description' => 'Xử lý hồ sơ được phân công'],
            ]);
        }

        if (Schema::hasTable('permissions')) {
            DB::table('permissions')->insertOrIgnore([
                ['name' => 'Quản lý vai trò', 'code' => 'role.manage', 'description' => 'Quản lý vai trò trong hệ thống.'],
                ['name' => 'Quản lý quyền', 'code' => 'permission.manage', 'description' => 'Quản lý các quyền hệ thống.'],
                ['name' => 'Xem hồ sơ', 'code' => 'document.view', 'description' => 'Xem danh sách và chi tiết hồ sơ.'],
                ['name' => 'Tạo hồ sơ', 'code' => 'document.create', 'description' => 'Tạo hồ sơ mới.'],
                ['name' => 'Cập nhật hồ sơ', 'code' => 'document.update', 'description' => 'Chỉnh sửa thông tin hồ sơ.'],
                ['name' => 'Duyệt hồ sơ', 'code' => 'document.approve', 'description' => 'Phê duyệt hoặc từ chối hồ sơ.'],
            ]);
        }

        if (Schema::hasTable('role_permissions') && Schema::hasTable('roles') && Schema::hasTable('permissions')) {
            $rolePermissions = [
                'ADMIN' => ['role.manage', 'permission.manage', 'document.view', 'document.create', 'document.update', 'document.approve'],
                'SECRETARY' => ['document.view', 'document.create', 'document.update'],
                'STAFF' => ['document.view', 'document.update'],
            ];

            foreach ($rolePermissions as $roleCode => $permissionCodes) {
                $roleId = DB::table('roles')->where('code', $roleCode)->value('id');

                if (! $roleId) {
                    continue;
                }

                $permissionIds = DB::table('permissions')->whereIn('code', $permissionCodes)->pluck('id')->all();

                foreach ($permissionIds as $permissionId) {
                    DB::table('role_permissions')->insertOrIgnore([
                        'role_id' => $roleId,
                        'permission_id' => $permissionId,
                    ]);
                }
            }
        }

        if (Schema::hasTable('workflow_states')) {
            DB::table('workflow_states')->insertOrIgnore([
                ['code' => 'NEW', 'name' => 'Mới tạo', 'description' => 'Hồ sơ vừa được tạo và đang chờ tiếp nhận.', 'is_initial' => true, 'is_final' => false],
                ['code' => 'PENDING_REVIEW', 'name' => 'Chờ xử lý', 'description' => 'Hồ sơ đã được tiếp nhận và đang chờ nhân viên xử lý.', 'is_initial' => false, 'is_final' => false],
                ['code' => 'IN_PROGRESS', 'name' => 'Đang xử lý', 'description' => 'Hồ sơ đang được xử lý bởi nhân viên.', 'is_initial' => false, 'is_final' => false],
                ['code' => 'APPROVED', 'name' => 'Đã duyệt', 'description' => 'Hồ sơ đã hoàn tất và được phê duyệt.', 'is_initial' => false, 'is_final' => true],
                ['code' => 'REJECTED', 'name' => 'Từ chối', 'description' => 'Hồ sơ bị từ chối hoặc yêu cầu bổ sung thông tin.', 'is_initial' => false, 'is_final' => true],
            ]);
        }

        if (Schema::hasTable('workflow_transitions') && Schema::hasTable('workflow_states') && Schema::hasTable('roles')) {
            $states = DB::table('workflow_states')->pluck('id', 'code');
            $roles = DB::table('roles')->pluck('id', 'code');

            $transitionMap = [
                ['from' => 'NEW', 'to' => 'PENDING_REVIEW', 'role' => 'SECRETARY', 'action' => 'Tiếp nhận', 'description' => 'Thư ký tiếp nhận hồ sơ mới.'],
                ['from' => 'PENDING_REVIEW', 'to' => 'IN_PROGRESS', 'role' => 'STAFF', 'action' => 'Nhận xử lý', 'description' => 'Nhân viên bắt đầu xử lý hồ sơ.'],
                ['from' => 'IN_PROGRESS', 'to' => 'APPROVED', 'role' => 'STAFF', 'action' => 'Duyệt', 'description' => 'Nhân viên phê duyệt hồ sơ.'],
                ['from' => 'IN_PROGRESS', 'to' => 'REJECTED', 'role' => 'SECRETARY', 'action' => 'Từ chối', 'description' => 'Thư ký từ chối hồ sơ hoặc yêu cầu bổ sung thông tin.'],
            ];

            foreach ($transitionMap as $transition) {
                $fromStateId = $states[$transition['from']] ?? null;
                $toStateId = $states[$transition['to']] ?? null;
                $roleId = $roles[$transition['role']] ?? null;

                if (! $fromStateId || ! $toStateId || ! $roleId) {
                    continue;
                }

                DB::table('workflow_transitions')->insertOrIgnore([
                    'from_state_id' => $fromStateId,
                    'to_state_id' => $toStateId,
                    'role_id' => $roleId,
                    'action' => $transition['action'],
                    'description' => $transition['description'],
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally empty to preserve seeded reference data for application use.
    }
};
