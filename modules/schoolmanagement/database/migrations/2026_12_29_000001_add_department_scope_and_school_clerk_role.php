<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Staff limited to one department (e.g. the school), and the "school_clerk"
 * role: sees and admits the department's students and collects their fees,
 * without fee totals or reports.
 *
 * Upgrade-safe: literal strings, DB::table(), idempotent.
 */
return new class () extends Migration {
    private const CLERK_PERMISSIONS = [
        'school_student.view', 'school_student.create', 'school_student.edit',
        'school_fee.view', 'school_fee.collect',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('school_campus_users')) {
            return;
        }

        // Allow the new staff type (keeps every existing value; still required).
        Schema::table('school_campus_users', function (Blueprint $table) {
            $table->enum('role_type', [
                'main_manager',
                'assistant_manager',
                'account_manager',
                'assistant_account_manager',
                'exam_manager',
                'exam_assistant_manager',
                'accounts_exam',
                'teacher',
                'school_clerk',
            ])->change();
        });

        if (! Schema::hasColumn('school_campus_users', 'department_id')) {
            Schema::table('school_campus_users', function (Blueprint $table) {
                $table->foreignId('department_id')->nullable()->after('campus_id')->constrained('school_departments')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('roles') || ! Schema::hasTable('permissions')) {
            return;
        }

        $now = now();
        if (! DB::table('roles')->where('name', 'school_clerk')->where('guard_name', 'web')->exists()) {
            DB::table('roles')->insert(['name' => 'school_clerk', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now]);
        }
        $roleId = DB::table('roles')->where('name', 'school_clerk')->where('guard_name', 'web')->value('id');

        foreach (self::CLERK_PERMISSIONS as $name) {
            if (! DB::table('permissions')->where('name', $name)->where('guard_name', 'web')->exists()) {
                DB::table('permissions')->insert(['name' => $name, 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now]);
            }
            $permissionId = DB::table('permissions')->where('name', $name)->where('guard_name', 'web')->value('id');
            DB::table('role_has_permissions')->updateOrInsert(['permission_id' => $permissionId, 'role_id' => $roleId]);
        }

        try {
            app('cache')->forget('spatie.permission.cache');
        } catch (\Throwable) {
            // rebuilt lazily
        }
    }

    public function down(): void
    {
        $roleId = DB::table('roles')->where('name', 'school_clerk')->where('guard_name', 'web')->value('id');
        if ($roleId) {
            DB::table('role_has_permissions')->where('role_id', $roleId)->delete();
            DB::table('model_has_roles')->where('role_id', $roleId)->delete();
            DB::table('roles')->where('id', $roleId)->delete();
        }

        if (Schema::hasColumn('school_campus_users', 'department_id')) {
            Schema::table('school_campus_users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('department_id');
            });
        }
    }
};
