<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Monthly hostel charges of resident students, next to the food charges of
 * non-resident ones.
 *
 * Upgrade-safe: literal strings, idempotent.
 */
return new class () extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('school_students', 'hostel_charges')) {
            Schema::table('school_students', function (Blueprint $table) {
                $table->decimal('hostel_charges', 10, 2)->nullable()->after('food_charges');
            });
        }

        if (! Schema::hasColumn('school_fee_payments', 'hostel_charges')) {
            Schema::table('school_fee_payments', function (Blueprint $table) {
                $table->decimal('hostel_charges', 10, 2)->nullable()->after('food_charges');
            });
        }

        if (! Schema::hasColumn('school_student_fee_changes', 'old_hostel_charges')) {
            Schema::table('school_student_fee_changes', function (Blueprint $table) {
                $table->decimal('old_hostel_charges', 10, 2)->default(0)->after('old_food_charges');
            });
        }
    }

    public function down(): void
    {
        Schema::table('school_students', fn (Blueprint $table) => $table->dropColumn('hostel_charges'));
        Schema::table('school_fee_payments', fn (Blueprint $table) => $table->dropColumn('hostel_charges'));
        Schema::table('school_student_fee_changes', fn (Blueprint $table) => $table->dropColumn('old_hostel_charges'));
    }
};
