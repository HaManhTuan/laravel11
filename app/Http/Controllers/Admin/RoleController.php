<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Http\Resources\PermissionResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\AdminResource;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RoleController extends Controller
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
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $roles = $this->roleService->getAllRoles();
            return $this->roleService->successResponse(
                RoleResource::collection($roles),
                'Lấy danh sách vai trò thành công'
            );
        } catch (\Exception $e) {
            return $this->roleService->handleException($e, 'Có lỗi xảy ra khi lấy danh sách vai trò');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreRoleRequest $request
     * @return JsonResponse
     */
    public function store(StoreRoleRequest $request): JsonResponse
    {
        try {
            $role = $this->roleService->createRole($request->validated());
            return $this->roleService->createdResponse(
                new RoleResource($role),
                "Đã tạo vai trò '{$role->name}' thành công"
            );
        } catch (\Exception $e) {
            return $this->roleService->handleException($e, 'Có lỗi xảy ra khi tạo vai trò');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $role = $this->roleService->getRoleById($id);
            return $this->roleService->successResponse(
                new RoleResource($role),
                'Lấy thông tin vai trò thành công'
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->roleService->notFoundResponse('Vai trò không tồn tại');
        } catch (\Exception $e) {
            return $this->roleService->handleException($e, 'Có lỗi xảy ra khi lấy thông tin vai trò');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateRoleRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateRoleRequest $request, int $id): JsonResponse
    {
        try {
            $role = $this->roleService->updateRole($id, $request->validated());
            return $this->roleService->updatedResponse(
                new RoleResource($role),
                "Đã cập nhật vai trò '{$role->name}' thành công"
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->roleService->notFoundResponse('Vai trò không tồn tại');
        } catch (\Exception $e) {
            return $this->roleService->handleException($e, 'Có lỗi xảy ra khi cập nhật vai trò');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->roleService->deleteRole($id);
            return $this->roleService->deletedResponse('Đã xóa vai trò thành công');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->roleService->notFoundResponse('Vai trò không tồn tại');
        } catch (\Exception $e) {
            Log::error("Lỗi khi xóa role: " . $e->getMessage());
            return $this->roleService->errorResponse($e->getMessage(), null, 400);
        }
    }

    /**
     * Lấy danh sách permissions
     *
     * @return JsonResponse
     */
    public function permissions(): JsonResponse
    {
        try {
            $permissions = $this->roleService->getAllPermissions();
            return $this->roleService->successResponse(
                PermissionResource::collection($permissions),
                'Lấy danh sách quyền thành công'
            );
        } catch (\Exception $e) {
            return $this->roleService->handleException($e, 'Có lỗi xảy ra khi lấy danh sách quyền');
        }
    }

    /**
     * Lấy danh sách users và admins có role cụ thể
     *
     * @param int $id
     * @return JsonResponse
     */
    public function users(int $id): JsonResponse
    {
        try {
            $result = $this->roleService->getUsersByRole($id);
            return $this->roleService->successResponse(
                [
                    'users' => UserResource::collection($result['users']),
                    'admins' => AdminResource::collection($result['admins']),
                ],
                'Lấy danh sách người dùng thành công'
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->roleService->notFoundResponse('Vai trò không tồn tại');
        } catch (\Exception $e) {
            return $this->roleService->handleException($e, 'Có lỗi xảy ra khi lấy danh sách người dùng');
        }
    }
}
