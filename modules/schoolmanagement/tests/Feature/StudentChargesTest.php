<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\SchoolManagement\Models\Campus;
use Modules\SchoolManagement\Models\FeePayment;
use Modules\SchoolManagement\Models\SchoolClass;
use Modules\SchoolManagement\Models\Section;
use Modules\SchoolManagement\Models\Student;
use Modules\SchoolManagement\Services\FeeRateService;
use Modules\SchoolManagement\Services\FeeService;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(VerifyCsrfToken::class);
    $this->travelTo('2026-12-17');
    Storage::fake('public');

    $permissions = ['school_student.view', 'school_student.create', 'school_student.edit', 'school_fee.view', 'school_fee.set', 'school_fee.collect'];
    foreach ($permissions as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']));
    $this->admin->givePermissionTo($permissions);

    $this->form = fn (array $extra = []) => array_merge([
        'student_name' => 'Ali',
        'campus_id' => ($campus = Campus::factory()->create())->id,
        'class_id' => ($class = SchoolClass::factory()->create(['campus_id' => $campus->id]))->id,
        'section_id' => Section::factory()->create(['class_id' => $class->id])->id,
        'admission_no' => '26999',
        'admission_date' => '2026-10-01',
        'monthly_fee' => 1000,
        'enrollment_status' => 'enrolled',
        'residential_status' => 'non_resident',
        'food_at_madrasa' => 0,
        'student_image' => UploadedFile::fake()->create('ali.jpg', 10, 'image/jpeg'),
    ], $extra);
    $this->store = fn (array $extra = []) => $this->actingAs($this->admin)->post(route('school.students.store'), ($this->form)($extra));
});

test('admission number and photo are required for a new student', function () {
    ($this->store)(['admission_no' => '', 'student_image' => null])->assertSessionHasErrors(['admission_no', 'student_image']);
    expect(Student::count())->toBe(0);

    ($this->store)()->assertSessionHasNoErrors();
    expect(Student::sole()->admission_no)->toBe('26999')->and(Student::sole()->student_image)->not->toBeNull();
});

test('editing needs a photo only when none is saved', function () {
    $student = Student::factory()->create(['student_image' => null]);
    $url = route('school.students.update', $student->id);

    $this->actingAs($this->admin)->put($url, ($this->form)(['student_image' => null]))->assertSessionHasErrors('student_image');

    $student->update(['student_image' => 'school/students/photos/a.jpg']);
    $this->actingAs($this->admin)->put($url, ($this->form)(['student_image' => null]))->assertSessionHasNoErrors();
    expect($student->fresh()->student_image)->toBe('school/students/photos/a.jpg');
});

test('hostel charges may be left empty but a non-resident who eats needs meal charges', function () {
    ($this->store)(['residential_status' => 'resident', 'admission_no' => '26998'])->assertSessionHasNoErrors();
    expect(app(FeeRateService::class)->currentCharge(Student::sole())['total'])->toBe(1000.0);
    Student::sole()->forceDelete();

    ($this->store)(['food_at_madrasa' => 1])->assertSessionHasErrors('food_charges');
    ($this->store)(['residential_status' => 'resident', 'hostel_charges' => 2500])->assertSessionHasNoErrors();

    expect((float) Student::sole()->hostel_charges)->toBe(2500.0)
        ->and(app(FeeRateService::class)->currentCharge(Student::sole())['total'])->toBe(3500.0);
});

test('hostel charges never apply to a non-resident', function () {
    $student = Student::factory()->create(['monthly_fee' => 1000, 'residential_status' => 'non_resident', 'hostel_charges' => 2500]);

    expect(app(FeeRateService::class)->currentCharge($student)['total'])->toBe(1000.0);
});

test('new hostel charges start this month and are collected and reported', function () {
    $student = Student::factory()->create(['monthly_fee' => 1000, 'admission_date' => '2026-11-01', 'residential_status' => 'resident', 'student_image' => 'a.jpg']);
    $this->actingAs($this->admin)->put(route('school.students.update', $student->id), ($this->form)([
        'admission_date' => '2026-11-01', 'residential_status' => 'resident', 'hostel_charges' => 2500, 'student_image' => null,
    ]))->assertSessionHasNoErrors();

    $fees = app(FeeService::class);
    $dues = collect($fees->dues($student->fresh()))->pluck('due', 'month');
    expect($dues['2026-11'])->toBe(1000.0)->and($dues['2026-12'])->toBe(3500.0);

    // Paid in two parts: the month's charge is still counted once.
    foreach ([2000, 1500] as $amount) {
        $fees->collect(['student_id' => $student->id, 'months' => ['2026-12'], 'amount_paid' => $amount, 'payment_method' => 'cash'], $this->admin->id);
    }
    expect((float) FeePayment::query()->sum('hostel_charges'))->toBe(2500.0)
        ->and(FeePayment::query()->get()->sum('total_due'))->toBe(3500.0)
        ->and((float) FeePayment::query()->selectRaw('SUM(' . FeePayment::DUE_SQL . ') as due')->value('due'))->toBe(3500.0)
        ->and(collect($fees->dues($student->fresh()))->pluck('month'))->not->toContain('2026-12');
});

test('hostel charges can be changed from the fee popup', function () {
    $student = Student::factory()->create(['monthly_fee' => 1000, 'residential_status' => 'resident', 'hostel_charges' => 2000]);

    $this->actingAs($this->admin)->putJson(route('school.fees.sheet.update'), [
        'from_month' => '2026-12', 'fees' => [$student->id => ['monthly_fee' => 1000, 'hostel_charges' => 3000]],
    ])->assertOk()->assertJsonPath('rows.0.hostel', 3000);

    $this->actingAs($this->admin)->get(route('school.fees.sheet'))->assertOk()->assertSee('Hostel Charges');
    $this->actingAs($this->admin)->get(route('school.students.show', $student->id))->assertOk()->assertSee('PKR 3,000');
    $this->actingAs($this->admin)->getJson(route('school.students.data'))->assertJsonPath('data.0.hostel_charges', 3000);
});

test('bad input is refused on the form instead of failing in the database', function () {
    $taken = User::factory()->create(['email' => 'taken@example.com']);
    $student = Student::factory()->create(['student_image' => 'a.jpg']);
    $bad = [
        'class_id' => '', 'monthly_fee' => '', 'admission_date' => '', 'student_name' => str_repeat('a', 192),
        'residential_status' => '', 'enrollment_status' => '', 'date_of_birth' => '2027-01-01', 'email' => $taken->email,
    ];

    ($this->store)($bad)->assertSessionHasErrors(array_keys($bad));
    $this->actingAs($this->admin)->put(route('school.students.update', $student->id), ($this->form)($bad))->assertSessionHasErrors(array_keys($bad));

    expect(Student::count())->toBe(1);
});

test('the form shows the urdu message and keeps what was typed', function () {
    app()->setLocale('ur');
    $this->from(route('school.students.create'))->followingRedirects();

    ($this->store)(['class_id' => '', 'student_name' => 'Typed Name'])
        ->assertOk()->assertSee('جماعت لازمی ہے')->assertSee('Typed Name');
});

test('the login email of the student can stay the same', function () {
    $user = User::factory()->create(['email' => 'own@example.com']);
    $student = Student::factory()->create(['student_image' => 'a.jpg', 'user_id' => $user->id]);

    $this->actingAs($this->admin)->put(route('school.students.update', $student->id), ($this->form)(['email' => 'own@example.com', 'student_image' => null]))
        ->assertSessionHasNoErrors();
});
