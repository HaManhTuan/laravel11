# API Endpoints - Module Phân quyền

## Cài đặt

1. Cài đặt package spatie/laravel-permission:
```bash
composer install
```

2. Chạy migrations:
```bash
php artisan migrate
```

3. Chạy seeder để tạo roles và permissions:
```bash
php artisan db:seed --class=RolePermissionSeeder
```

## Base URL
Tất cả API endpoints có prefix: `/api/v1`

## Authentication
Tất cả endpoints yêu cầu authentication. Sử dụng middleware `auth:api`.

## Response Format

### Success Response
```json
{
    "success": true,
    "message": "Thông báo thành công",
    "data": {}
}
```

### Error Response
```json
{
    "success": false,
    "message": "Thông báo lỗi",
    "errors": {}
}
```

## Endpoints

### 1. Quản lý Roles

#### Lấy danh sách roles
- **GET** `/api/v1/roles`
- **Permission**: `manage roles`
- **Response**: Danh sách roles với permissions

#### Tạo role mới
- **POST** `/api/v1/roles`
- **Permission**: `manage roles`
- **Body**:
```json
{
    "name": "Tên vai trò",
    "permission_ids": [1, 2, 3]
}
```

#### Lấy thông tin role
- **GET** `/api/v1/roles/{id}`
- **Permission**: `manage roles`
- **Response**: Thông tin role với permissions

#### Cập nhật role
- **PUT/PATCH** `/api/v1/roles/{id}`
- **Permission**: `manage roles`
- **Body**:
```json
{
    "name": "Tên vai trò mới",
    "permission_ids": [1, 2, 3]
}
```

#### Xóa role
- **DELETE** `/api/v1/roles/{id}`
- **Permission**: `manage roles`

#### Lấy danh sách users có role
- **GET** `/api/v1/roles/{id}/users`
- **Permission**: `manage roles`
- **Response**: Danh sách users có role này

### 2. Quản lý Permissions

#### Lấy danh sách permissions
- **GET** `/api/v1/permissions`
- **Permission**: Chỉ cần authentication
- **Response**: Danh sách tất cả permissions

### 3. Gán Roles cho Users

#### Lấy thông tin roles của user
- **GET** `/api/v1/users/{user_id}/roles`
- **Permission**: `assign roles`
- **Response**: 
```json
{
    "success": true,
    "message": "...",
    "data": {
        "user": {...},
        "available_roles": [...]
    }
}
```

#### Cập nhật roles cho user
- **PUT** `/api/v1/users/{user_id}/roles`
- **Permission**: `assign roles`
- **Body**:
```json
{
    "role_ids": [1, 2, 3]
}
```

## Roles mặc định

1. **Admin**: Có tất cả quyền
2. **Lead Staff**: Quản lý staff, dịch vụ, xem báo cáo
3. **Staff**: Quản lý dịch vụ cơ bản, khách hàng, xe
4. **Accountant**: Quản lý hóa đơn, xem báo cáo tài chính

## Permissions

Danh sách đầy đủ permissions được tạo trong seeder. Xem file `database/seeders/RolePermissionSeeder.php` để biết chi tiết.

