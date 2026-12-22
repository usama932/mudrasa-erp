<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Public website: news posts, gallery photos and online admission applications,
 * with the permissions to manage them.
 *
 * Upgrade-safe: literal strings, DB::table(), idempotent.
 */
return new class () extends Migration {
    private const PERMISSIONS = [
        'school_website' => ['school_website.manage'],
        'school_admission' => ['school_admission.view', 'school_admission.manage'],
    ];

    /** role name => permissions it receives */
    private const ROLE_GRANTS = [
        'superadmin' => '*',
        'admin' => '*',
        'campus_main_manager' => ['school_admission.view', 'school_admission.manage'],
        'campus_manager' => ['school_admission.view', 'school_admission.manage'],
    ];

    public function up(): void
    {
        if (! Schema::hasTable('school_website_posts')) {
            Schema::create('school_website_posts', function (Blueprint $table) {
                $table->id();
                $table->string('title', 191);
                $table->text('body');
                $table->string('image', 191)->nullable();
                $table->boolean('is_published')->default(true);
                $table->date('published_on');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->index(['is_published', 'published_on']);
            });
        }

        if (! Schema::hasTable('school_website_photos')) {
            Schema::create('school_website_photos', function (Blueprint $table) {
                $table->id();
                $table->string('title', 191)->nullable();
                $table->string('image', 191);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('school_admission_applications')) {
            Schema::create('school_admission_applications', function (Blueprint $table) {
                $table->id();
                $table->string('program', 20);
                $table->foreignId('campus_id')->nullable()->constrained('school_campuses')->nullOnDelete();
                $table->string('student_name', 191);
                $table->string('father_name', 191);
                $table->date('date_of_birth')->nullable();
                $table->decimal('para_quantity', 4, 1)->nullable();
                $table->string('phone', 30);
                $table->string('whatsapp', 30)->nullable();
                $table->string('address', 500)->nullable();
                $table->string('previous_education', 191)->nullable();
                $table->text('message')->nullable();
                // new | contacted | admitted | rejected
                $table->string('status', 20)->default('new');
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
                $table->index(['status', 'created_at']);
            });
        }

        $this->seedPermissions();
    }

    public function down(): void
    {
        Schema::dropIfExists('school_admission_applications');
        Schema::dropIfExists('school_website_photos');
        Schema::dropIfExists('school_website_posts');

        $ids = DB::table('permissions')->where('guard_name', 'web')->whereIn('name', array_merge(...array_values(self::PERMISSIONS)))->pluck('id');
        DB::table('role_has_permissions')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('id', $ids)->delete();
    }

    private function seedPermissions(): void
    {
        if (! Schema::hasTable('permissions') || ! Schema::hasTable('roles')) {
            return;
        }

        $now = now();
        $hasGroup = Schema::hasColumn('permissions', 'group_name');
        $all = [];
        foreach (self::PERMISSIONS as $group => $names) {
            foreach ($names as $name) {
                $values = ['name' => $name, 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now];
                if ($hasGroup) {
                    $values['group_name'] = $group;
                }
                DB::table('permissions')->updateOrInsert(['name' => $name, 'guard_name' => 'web'], $values);
                $all[] = $name;
            }
        }

        $ids = DB::table('permissions')->where('guard_name', 'web')->whereIn('name', $all)->pluck('id', 'name');
        foreach (self::ROLE_GRANTS as $roleName => $grants) {
            // Role names exist in mixed case ("Superadmin", "Admin").
            $roles = DB::table('roles')->where('guard_name', 'web')->whereRaw('LOWER(name) = ?', [$roleName])->pluck('id');
            foreach ($roles as $roleId) {
                foreach ($grants === '*' ? $all : $grants as $name) {
                    DB::table('role_has_permissions')->updateOrInsert(['permission_id' => $ids[$name], 'role_id' => $roleId]);
                }
            }
        }

        try {
            app('cache')->forget('spatie.permission.cache');
        } catch (\Throwable) {
            // rebuilt lazily
        }
    }
};
