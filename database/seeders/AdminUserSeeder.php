<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo Admin mẫu với role Admin
        $adminRole = Role::where('name', 'Admin')->first();

        if ($adminRole) {
            $admin = Admin::firstOrCreate(
                ['email' => 'admin@garaoto.com'],
                [
                    'name' => 'Giám đốc Gara',
                    'password' => Hash::make('password'),
                    'phone' => '0123456789',
                    'status' => 'active',
                ]
            );

            if (!$admin->hasRole('Admin')) {
                $admin->assignRole('Admin');
            }

            Log::info("Đã tạo Admin: {$admin->email}");
        }

        // Tạo Lead Staff mẫu
        $leadStaffRole = Role::where('name', 'Lead Staff')->first();

        if ($leadStaffRole) {
            $leadStaff = User::firstOrCreate(
                ['email' => 'leadstaff@garaoto.com'],
                [
                    'name' => 'Trưởng Nhóm Staff',
                    'password' => Hash::make('password'),
                    'phone' => '0123456780',
                    'address' => '123 Đường ABC, Quận 1, TP.HCM',
                    'status' => 'active',
                    'employee_code' => 'LS001',
                    'hire_date' => now()->subMonths(12),
                ]
            );

            if (!$leadStaff->hasRole('Lead Staff')) {
                $leadStaff->assignRole('Lead Staff');
            }

            Log::info("Đã tạo Lead Staff: {$leadStaff->email}");
        }

        // Tạo Staff mẫu
        $staffRole = Role::where('name', 'Staff')->first();

        if ($staffRole) {
            $staff = User::firstOrCreate(
                ['email' => 'staff@garaoto.com'],
                [
                    'name' => 'Nhân viên Staff',
                    'password' => Hash::make('password'),
                    'phone' => '0123456781',
                    'address' => '456 Đường XYZ, Quận 2, TP.HCM',
                    'status' => 'active',
                    'employee_code' => 'ST001',
                    'hire_date' => now()->subMonths(6),
                ]
            );

            if (!$staff->hasRole('Staff')) {
                $staff->assignRole('Staff');
            }

            Log::info("Đã tạo Staff: {$staff->email}");
        }

        // Tạo Accountant mẫu
        $accountantRole = Role::where('name', 'Accountant')->first();

        if ($accountantRole) {
            $accountant = User::firstOrCreate(
                ['email' => 'accountant@garaoto.com'],
                [
                    'name' => 'Kế toán',
                    'password' => Hash::make('password'),
                    'phone' => '0123456782',
                    'address' => '789 Đường DEF, Quận 3, TP.HCM',
                    'status' => 'active',
                    'employee_code' => 'AC001',
                    'hire_date' => now()->subMonths(9),
                ]
            );

            if (!$accountant->hasRole('Accountant')) {
                $accountant->assignRole('Accountant');
            }

            Log::info("Đã tạo Accountant: {$accountant->email}");
        }
    }
}
