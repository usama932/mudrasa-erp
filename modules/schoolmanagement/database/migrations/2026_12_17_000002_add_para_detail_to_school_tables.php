<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Words that go with the number of paras, e.g. "a quarter of para 16": on the
 * student, and on each hifz exam as it was at that time.
 *
 * Upgrade-safe: literal strings, idempotent.
 */
return new class () extends Migration {
    public function up(): void
    {
        foreach (['school_students' => 'para_quantity', 'school_hifz_exam_entries' => 'paras'] as $name => $after) {
            if (! Schema::hasColumn($name, 'para_detail')) {
                Schema::table($name, function (Blueprint $table) use ($after) {
                    $table->string('para_detail', 100)->nullable()->after($after);
                });
            }
        }
    }

    public function down(): void
    {
        Schema::table('school_students', fn (Blueprint $table) => $table->dropColumn('para_detail'));
        Schema::table('school_hifz_exam_entries', fn (Blueprint $table) => $table->dropColumn('para_detail'));
    }
};
