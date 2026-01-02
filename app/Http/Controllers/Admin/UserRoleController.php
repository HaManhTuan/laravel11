<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignRoleRequest;
use App\Http\Resources\RoleResource;
use App\Http\Resources\UserResource;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class UserRoleController extends Controller
{
    /**
     * @var RoleService
     */
    protected $roleService;

    /**
     * Constructor
     *
     * @param RoleService $roleService
     */
    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * Hiển thị thông tin roles của user
     *
     * @param int $userId
     * @return JsonResponse
     */
    public function show(int $userId): JsonResponse
    {
        try {
            $user = \App\Models\User::with('roles')->findOrFail($userId);
            return $this->roleService->successResponse(
                [
                    'user' => new UserResource($user),
                    'available_roles' => RoleResource::collection($this->roleService->getAllRoles()),
                ],
                'Lấy thông tin vai trò của người dùng thành công'
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->roleService->notFoundResponse('Người dùng không tồn tại');
        } catch (\Exception $e) {
            return $this->roleService->handleException($e, 'Có lỗi xảy ra khi lấy thông tin vai trò');
        }
    }

    /**
     * Cập nhật roles cho user
     *
     * @param AssignRoleRequest $request
     * @param int $userId
     * @return JsonResponse
     */
    public function update(AssignRoleRequest $request, int $userId): JsonResponse
    {
        try {
            $user = $this->roleService->assignRolesToUser($userId, $request->validated()['role_ids']);
            return $this->roleService->updatedResponse(
                new UserResource($user),
                "Đã cập nhật vai trò cho người dùng '{$user->name}' thành công"
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->roleService->notFoundResponse('Người dùng không tồn tại');
        } catch (\Exception $e) {
            return $this->roleService->handleException($e, 'Có lỗi xảy ra khi cập nhật vai trò');
        }
    }
}
