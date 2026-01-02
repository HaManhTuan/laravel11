<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\AdminResource;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * @var AuthService
     */
    protected $authService;

    /**
     * Constructor
     *
     * @param AuthService $authService
     */
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Đăng nhập
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $credentials = $request->only(['email', 'password']);
            $userType = $request->input('user_type');

            $result = $this->authService->login($credentials, $userType);

            // Format user data dựa trên type
            $userResource = $userType === 'admin' 
                ? new AdminResource($result['user'])
                : new UserResource($result['user']);

            return $this->authService->successResponse(
                [
                    'user' => $userResource,
                    'access_token' => $result['token'],
                    'token_type' => $result['token_type'],
                    'expires_at' => $result['expires_at'],
                ],
                'Đăng nhập thành công'
            );
        } catch (\Exception $e) {
            return $this->authService->errorResponse(
                $e->getMessage(),
                null,
                401
            );
        }
    }

    /**
     * Lấy thông tin user hiện tại
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function info(Request $request): JsonResponse
    {
        try {
            $user = $this->authService->getCurrentUser();

            if (!$user) {
                return $this->authService->errorResponse(
                    'Người dùng chưa đăng nhập',
                    null,
                    401
                );
            }

            // Xác định resource dựa trên model type
            $userResource = $user instanceof \App\Models\Admin
                ? new AdminResource($user->load('roles', 'permissions'))
                : new UserResource($user->load('roles', 'permissions'));

            return $this->authService->successResponse(
                $userResource,
                'Lấy thông tin người dùng thành công'
            );
        } catch (\Exception $e) {
            return $this->authService->handleException(
                $e,
                'Có lỗi xảy ra khi lấy thông tin người dùng'
            );
        }
    }

    /**
     * Đăng xuất
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $this->authService->logout();

            return $this->authService->successResponse(
                null,
                'Đăng xuất thành công'
            );
        } catch (\Exception $e) {
            return $this->authService->handleException(
                $e,
                'Có lỗi xảy ra khi đăng xuất'
            );
        }
    }
}
