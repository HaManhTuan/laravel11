<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AuthService extends BaseService
{
    /**
     * Đăng nhập cho Admin hoặc User
     *
     * @param array $credentials
     * @param string $userType
     * @return array
     * @throws \Exception
     */
    public function login(array $credentials, string $userType): array
    {
        $email = $credentials['email'];
        $password = $credentials['password'];

        // Xác định model và guard dựa trên user_type
        if ($userType === 'admin') {
            $model = Admin::class;
            $guard = 'admin';
        } else {
            $model = User::class;
            $guard = 'api';
        }

        // Tìm user/admin
        $authenticatable = $model::where('email', $email)->first();

        if (!$authenticatable) {
            throw new \Exception('Email hoặc mật khẩu không đúng.');
        }

        // Kiểm tra status
        if (isset($authenticatable->status) && $authenticatable->status !== 'active') {
            throw new \Exception('Tài khoản của bạn đã bị vô hiệu hóa.');
        }

        // Kiểm tra mật khẩu
        if (!Hash::check($password, $authenticatable->password)) {
            Log::warning("Đăng nhập thất bại cho email: {$email}");
            throw new \Exception('Email hoặc mật khẩu không đúng.');
        }

        // Tạo token
        $tokenResult = $authenticatable->createToken('Personal Access Token');
        $token = $tokenResult->accessToken;
        $tokenModel = $tokenResult->token;

        Log::info("Đăng nhập thành công cho {$userType}: {$email}");

        return [
            'user' => $authenticatable,
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => $tokenModel->expires_at?->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Lấy thông tin user hiện tại
     *
     * @return \Illuminate\Contracts\Auth\Authenticatable|null
     */
    public function getCurrentUser()
    {
        // Passport tự động resolve user từ token, không cần chỉ định guard
        return Auth::user();
    }

    /**
     * Đăng xuất
     *
     * @return bool
     */
    public function logout(): bool
    {
        $user = $this->getCurrentUser();

        if ($user) {
            // Revoke tất cả tokens của user
            $user->tokens()->delete();
            Log::info("Đăng xuất thành công cho user ID: {$user->id}");
            return true;
        }

        return false;
    }
}

