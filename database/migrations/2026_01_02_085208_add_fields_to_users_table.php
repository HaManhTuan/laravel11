<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->text('address')->nullable()->after('phone');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('address');
            $table->date('date_of_birth')->nullable()->after('status');
            $table->string('employee_code')->unique()->nullable()->after('date_of_birth');
            $table->date('hire_date')->nullable()->after('employee_code');
            $table->softDeletes()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'address',
                'status',
                'date_of_birth',
                'employee_code',
                'hire_date',
                'deleted_at',
            ]);
        });
    }
};
