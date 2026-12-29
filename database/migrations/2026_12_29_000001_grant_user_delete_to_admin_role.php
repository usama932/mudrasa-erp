<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The Admin role may delete users (until now only the Superadmin could).
 *
 * Upgrade-safe: literal strings, DB::table(), idempotent.
 */
return new class () extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('roles') || ! Schema::hasTable('permissions') || ! Schema::hasTable('role_has_permissions')) {
            return;
        }

        $roleId = DB::table('roles')->where('name', 'Admin')->where('guard_name', 'web')->value('id');
        $permissionId = DB::table('permissions')->where('name', 'user.delete')->where('guard_name', 'web')->value('id');

        if ($roleId && $permissionId) {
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
        $roleId = DB::table('roles')->where('name', 'Admin')->where('guard_name', 'web')->value('id');
        $permissionId = DB::table('permissions')->where('name', 'user.delete')->where('guard_name', 'web')->value('id');

        if ($roleId && $permissionId) {
            DB::table('role_has_permissions')->where(['permission_id' => $permissionId, 'role_id' => $roleId])->delete();
        }
    }
};
