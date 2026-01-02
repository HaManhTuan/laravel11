<?php

namespace App\Services;

use App\Models\User;
use App\Models\Admin;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class RoleService extends BaseService
{
    /**
     * Lấy danh sách tất cả roles
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllRoles()
    {
        return Role::with('permissions')->orderBy('name')->get();
    }

    /**
     * Lấy thông tin role theo ID
     *
     * @param int $roleId
     * @return Role
     * @throws ModelNotFoundException
     */
    public function getRoleById(int $roleId): Role
    {
        $role = Role::with('permissions')->findOrFail($roleId);
        return $role;
    }

    /**
     * Tạo role mới
     *
     * @param array $data
     * @return Role
     */
    public function createRole(array $data): Role
    {
        return DB::transaction(function () use ($data) {
            $role = Role::create([
                'name' => $data['name'],
                'guard_name' => 'web',
            ]);

            if (isset($data['permission_ids']) && is_array($data['permission_ids'])) {
                $permissions = Permission::whereIn('id', $data['permission_ids'])->get();
                $role->syncPermissions($permissions);
            }

            Log::info("Đã tạo role mới: {$role->name}");

            return $role->load('permissions');
        });
    }

    /**
     * Cập nhật role
     *
     * @param int $roleId
     * @param array $data
     * @return Role
     * @throws ModelNotFoundException
     */
    public function updateRole(int $roleId, array $data): Role
    {
        return DB::transaction(function () use ($roleId, $data) {
            $role = Role::findOrFail($roleId);

            $role->update([
                'name' => $data['name'],
            ]);

            if (isset($data['permission_ids']) && is_array($data['permission_ids'])) {
                $permissions = Permission::whereIn('id', $data['permission_ids'])->get();
                $role->syncPermissions($permissions);
            } else {
                $role->syncPermissions([]);
            }

            Log::info("Đã cập nhật role: {$role->name}");

            return $role->load('permissions');
        });
    }

    /**
     * Xóa role
     *
     * @param int $roleId
     * @return bool
     * @throws ModelNotFoundException
     */
    public function deleteRole(int $roleId): bool
    {
        return DB::transaction(function () use ($roleId) {
            $role = Role::findOrFail($roleId);
            $roleName = $role->name;

            // Không cho phép xóa các role mặc định
            $defaultRoles = ['Admin', 'Lead Staff', 'Staff', 'Kế toán'];
            if (in_array($roleName, $defaultRoles)) {
                throw new \Exception("Không thể xóa vai trò mặc định: {$roleName}");
            }

            $role->delete();

            Log::info("Đã xóa role: {$roleName}");

            return true;
        });
    }

    /**
     * Gán roles cho user
     *
     * @param int $userId
     * @param array $roleIds
     * @return User
     * @throws ModelNotFoundException
     */
    public function assignRolesToUser(int $userId, array $roleIds): User
    {
        return DB::transaction(function () use ($userId, $roleIds) {
            $user = User::findOrFail($userId);
            $roles = Role::whereIn('id', $roleIds)->get();

            // Chỉ cho phép gán các role không phải Admin
            $adminRole = Role::where('name', 'Admin')->first();
            if ($adminRole && in_array($adminRole->id, $roleIds)) {
                throw new \Exception("Không thể gán role Admin cho User. Role Admin chỉ dành cho Admin.");
            }

            $user->syncRoles($roles);

            Log::info("Đã gán roles cho user ID: {$userId}");

            return $user->load('roles');
        });
    }

    /**
     * Gán roles cho admin
     *
     * @param int $adminId
     * @param array $roleIds
     * @return Admin
     * @throws ModelNotFoundException
     */
    public function assignRolesToAdmin(int $adminId, array $roleIds): Admin
    {
        return DB::transaction(function () use ($adminId, $roleIds) {
            $admin = Admin::findOrFail($adminId);
            $roles = Role::whereIn('id', $roleIds)->get();

            $admin->syncRoles($roles);

            Log::info("Đã gán roles cho admin ID: {$adminId}");

            return $admin->load('roles');
        });
    }

    /**
     * Lấy danh sách permissions
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllPermissions()
    {
        return Permission::orderBy('name')->get();
    }

    /**
     * Lấy danh sách users có role cụ thể
     *
     * @param int $roleId
     * @return array
     * @throws ModelNotFoundException
     */
    public function getUsersByRole(int $roleId): array
    {
        $role = Role::findOrFail($roleId);

        // Lấy users có role này
        $users = User::role($role->name)->get();

        // Lấy admins có role này
        $admins = Admin::role($role->name)->get();

        return [
            'users' => $users,
            'admins' => $admins,
        ];
    }
}

