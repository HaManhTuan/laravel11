# API Authentication - Laravel Passport

## Tổng quan

Hệ thống sử dụng Laravel Passport để xác thực API. Hỗ trợ đăng nhập cho cả **Admin** và **User** (Staff, Lead Staff, Accountant).

## Endpoints

### 1. Đăng nhập

**POST** `/api/v1/auth/login`

**Request Body:**
```json
{
    "email": "admin@garaoto.com",
    "password": "password",
    "user_type": "admin"
}
```

**user_type**: `admin` hoặc `user`

**Response Success (200):**
```json
{
    "success": true,
    "message": "Đăng nhập thành công",
    "data": {
        "user": {
            "id": 1,
            "name": "Giám đốc Gara",
            "email": "admin@garaoto.com",
            "phone": "0123456789",
            "status": "active",
            "roles": [...],
            "permissions": [...]
        },
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
        "token_type": "Bearer",
        "expires_at": "2026-01-17 09:00:00"
    }
}
```

**Response Error (401):**
```json
{
    "success": false,
    "message": "Email hoặc mật khẩu không đúng."
}
```

### 2. Lấy thông tin người dùng hiện tại

**GET** `/api/v1/auth/info`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response Success (200):**
```json
{
    "success": true,
    "message": "Lấy thông tin người dùng thành công",
    "data": {
        "id": 1,
        "name": "Giám đốc Gara",
        "email": "admin@garaoto.com",
        "phone": "0123456789",
        "status": "active",
        "roles": [
            {
                "id": 1,
                "name": "Admin",
                "permissions": [...]
            }
        ],
        "permissions": [...],
        "created_at": "2026-01-02 08:00:00",
        "updated_at": "2026-01-02 08:00:00"
    }
}
```

**Response Error (401):**
```json
{
    "success": false,
    "message": "Người dùng chưa đăng nhập"
}
```

### 3. Đăng xuất

**POST** `/api/v1/auth/logout`

**Headers:**
```
Authorization: Bearer {access_token}
```

**Response Success (200):**
```json
{
    "success": true,
    "message": "Đăng xuất thành công",
    "data": null
}
```

## Tài khoản mẫu

### Admin
- **Email**: `admin@garaoto.com`
- **Password**: `password`
- **Role**: Admin

### Lead Staff
- **Email**: `leadstaff@garaoto.com`
- **Password**: `password`
- **Role**: Lead Staff

### Staff
- **Email**: `staff@garaoto.com`
- **Password**: `password`
- **Role**: Staff

### Accountant
- **Email**: `accountant@garaoto.com`
- **Password**: `password`
- **Role**: Accountant

## Sử dụng Token

Sau khi đăng nhập thành công, sử dụng `access_token` trong header:

```
Authorization: Bearer {access_token}
```

Token có thời hạn 15 ngày. Sau khi hết hạn, cần đăng nhập lại để lấy token mới.

## Lưu ý

1. Tất cả các API endpoints được bảo vệ (trừ login) đều yêu cầu token trong header
2. Token sẽ tự động hết hạn sau 15 ngày
3. Khi đăng xuất, tất cả tokens của user sẽ bị revoke
4. Chỉ tài khoản có status = 'active' mới có thể đăng nhập

