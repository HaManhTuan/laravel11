<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Log;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Tạo permissions
        $permissions = [
            // Quản lý người dùng và phân quyền
            'manage users',
            'view users',
            'create users',
            'edit users',
            'delete users',
            'manage roles',
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',
            'assign roles',
            'manage permissions',
            'view permissions',
            'assign permissions',

            // Quản lý staff
            'manage staff',
            'view staff',
            'create staff',
            'edit staff',
            'delete staff',

            // Quản lý dịch vụ
            'manage services',
            'view services',
            'create services',
            'edit services',
            'delete services',

            // Quản lý hóa đơn
            'manage invoices',
            'view invoices',
            'create invoices',
            'edit invoices',
            'delete invoices',
            'approve invoices',

            // Quản lý khách hàng
            'manage customers',
            'view customers',
            'create customers',
            'edit customers',
            'delete customers',

            // Quản lý xe
            'manage vehicles',
            'view vehicles',
            'create vehicles',
            'edit vehicles',
            'delete vehicles',

            // Báo cáo
            'view reports',
            'view financial reports',
            'view service reports',
            'export reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web']
            );
        }

        Log::info('Đã tạo ' . count($permissions) . ' permissions');

        // Tạo roles
        $adminRole = Role::firstOrCreate(
            ['name' => 'Admin', 'guard_name' => 'web']
        );

        $leadStaffRole = Role::firstOrCreate(
            ['name' => 'Lead Staff', 'guard_name' => 'web']
        );

        $staffRole = Role::firstOrCreate(
            ['name' => 'Staff', 'guard_name' => 'web']
        );

        $accountantRole = Role::firstOrCreate(
            ['name' => 'Accountant', 'guard_name' => 'web']
        );

        Log::info('Đã tạo 4 roles: Admin, Lead Staff, Staff, Accountant');

        // Gán permissions cho Admin (tất cả quyền)
        $adminRole->givePermissionTo(Permission::all());
        Log::info('Đã gán tất cả permissions cho Admin');

        // Gán permissions cho Lead Staff
        $leadStaffPermissions = [
            'view users',
            'manage staff',
            'view staff',
            'create staff',
            'edit staff',
            'manage services',
            'view services',
            'create services',
            'edit services',
            'delete services',
            'view invoices',
            'manage customers',
            'view customers',
            'create customers',
            'edit customers',
            'manage vehicles',
            'view vehicles',
            'create vehicles',
            'edit vehicles',
            'view reports',
            'view service reports',
        ];
        $leadStaffRole->givePermissionTo($leadStaffPermissions);
        Log::info('Đã gán ' . count($leadStaffPermissions) . ' permissions cho Lead Staff');

        // Gán permissions cho Staff
        $staffPermissions = [
            'view services',
            'create services',
            'edit services',
            'view invoices',
            'view customers',
            'create customers',
            'edit customers',
            'view vehicles',
            'create vehicles',
            'edit vehicles',
        ];
        $staffRole->givePermissionTo($staffPermissions);
        Log::info('Đã gán ' . count($staffPermissions) . ' permissions cho Staff');

        // Gán permissions cho Kế toán
        $accountantPermissions = [
            'manage invoices',
            'view invoices',
            'create invoices',
            'edit invoices',
            'approve invoices',
            'view customers',
            'view vehicles',
            'view reports',
            'view financial reports',
            'export reports',
        ];
        $accountantRole->givePermissionTo($accountantPermissions);
        Log::info('Đã gán ' . count($accountantPermissions) . ' permissions cho Kế toán');
    }
}
