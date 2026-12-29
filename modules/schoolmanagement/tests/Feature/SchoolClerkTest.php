<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\SchoolManagement\Models\Campus;
use Modules\SchoolManagement\Models\CampusUser;
use Modules\SchoolManagement\Models\Department;
use Modules\SchoolManagement\Models\SchoolClass;
use Modules\SchoolManagement\Models\Student;
use Modules\SchoolManagement\Services\FeeService;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(VerifyCsrfToken::class);
    Storage::fake('public');

    $perms = ['school_manager.create', 'school_manager.edit', 'school_student.view', 'school_student.create', 'school_student.edit',
        'school_fee.view', 'school_fee.collect', 'school_fee.report', 'school_fee.set', 'school_fee.delete', 'school_campus.view'];
    foreach ($perms as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']));
    $this->admin->givePermissionTo($perms);

    $this->campus = Campus::factory()->create();
    $this->school = Department::factory()->create(['campus_id' => $this->campus->id, 'name' => 'School']);
    $this->hifz = Department::factory()->create(['campus_id' => $this->campus->id, 'name' => 'Hifz']);
    $this->schoolClass = SchoolClass::factory()->create(['campus_id' => $this->campus->id, 'department_id' => $this->school->id]);
    $this->hifzClass = SchoolClass::factory()->create(['campus_id' => $this->campus->id, 'department_id' => $this->hifz->id]);

    $student = fn (Department $d, SchoolClass $c, string $name) => Student::factory()->create([
        'campus_id' => $this->campus->id, 'department_id' => $d->id, 'class_id' => $c->id,
        'student_name' => $name, 'monthly_fee' => 1000, 'enrollment_status' => 'enrolled',
        'admission_date' => now()->startOfMonth(),
    ]);
    $this->pupil = $student($this->school, $this->schoolClass, 'School Pupil');
    $this->hafiz = $student($this->hifz, $this->hifzClass, 'Hifz Talib');

    // Created the way the admin does it, through the staff form.
    $this->actingAs($this->admin)->post(route('school.staff.store'), [
        'campus_id' => $this->campus->id, 'first_name' => 'Zulkifl', 'email' => 'zulkifl@example.test', 'username' => 'zulkifl.mdq',
        'password' => 'secret123', 'role_type' => 'school_clerk', 'department_id' => $this->school->id,
    ])->assertSessionHasNoErrors()->assertRedirect(route("school.staff.index"));
    $this->clerk = User::where('email', 'zulkifl@example.test')->sole()->fresh();
});

test('a school clerk must be limited to a department of their campus', function () {
    $other = Department::factory()->create(['campus_id' => Campus::factory()->create()->id]);
    $form = ['campus_id' => $this->campus->id, 'first_name' => 'X', 'password' => 'secret123', 'role_type' => 'school_clerk'];

    $this->actingAs($this->admin)->post(route('school.staff.store'), $form + ['email' => 'a@example.test', 'username' => 'a1'])->assertSessionHasErrors('department_id');
    $this->actingAs($this->admin)->post(route('school.staff.store'), $form + ['email' => 'b@example.test', 'username' => 'b1', 'department_id' => $other->id])->assertSessionHasErrors('department_id');

    expect(CampusUser::where('user_id', $this->clerk->id)->sole())
        ->role_type->toBe('school_clerk')
        ->department_id->toBe($this->school->id)
        ->and($this->clerk->hasRole('school_clerk'))->toBeTrue();
});

test('the clerk sees only the school students', function () {
    $this->actingAs($this->clerk)->getJson(route('school.students.data'))
        ->assertOk()->assertSee('School Pupil')->assertDontSee('Hifz Talib');
    $this->actingAs($this->clerk)->get(route('school.students.show', $this->pupil->id))->assertOk();
    $this->actingAs($this->clerk)->get(route('school.students.show', $this->hafiz->id))->assertNotFound();
    $this->actingAs($this->clerk)->get(route('school.students.edit', $this->hafiz->id))->assertNotFound();
});

test('the clerk admits students only into the school', function () {
    $form = [
        'student_name' => 'New Pupil', 'campus_id' => $this->campus->id, 'department_id' => $this->hifz->id,
        'admission_no' => '27001', 'admission_date' => now()->toDateString(), 'monthly_fee' => 800,
        'enrollment_status' => 'enrolled', 'residential_status' => 'non_resident', 'food_at_madrasa' => 0,
        'student_image' => UploadedFile::fake()->create('p.jpg', 10, 'image/jpeg'),
    ];

    $this->actingAs($this->clerk)->post(route('school.students.store'), $form + ['class_id' => $this->hifzClass->id])->assertSessionHasErrors('class_id');
    $this->actingAs($this->clerk)->post(route('school.students.store'), $form + ['class_id' => $this->schoolClass->id])->assertSessionHasNoErrors();

    expect(Student::where('admission_no', '27001')->sole()->department_id)->toBe($this->school->id);
});

test('the clerk collects school fees but not hifz fees', function () {
    $this->actingAs($this->clerk)->getJson(route('school.fees.search-student', ['q' => 'Pupil']))->assertOk()->assertSee('School Pupil');
    $this->actingAs($this->clerk)->getJson(route('school.fees.search-student', ['q' => 'Talib']))->assertOk()->assertDontSee('Hifz Talib');
    $this->actingAs($this->clerk)->getJson(route('school.fees.dues', $this->hafiz->id))->assertNotFound();

    $month = now()->format('Y-m');
    $this->actingAs($this->clerk)->post(route('school.fees.store'), ['student_id' => $this->hafiz->id, 'months' => [$month], 'amount_paid' => 1000, 'payment_method' => 'cash'])->assertForbidden();
    $this->actingAs($this->clerk)->post(route('school.fees.store'), ['student_id' => $this->pupil->id, 'months' => [$month], 'amount_paid' => 1000, 'payment_method' => 'cash'])->assertRedirect();

    $mine = Modules\SchoolManagement\Models\FeeReceipt::where("student_id", $this->pupil->id)->sole()->id;
    $this->actingAs($this->clerk)->get(route('school.fees.receipt', $mine))->assertOk();

    $theirs = app(FeeService::class)->collect(['student_id' => $this->hafiz->id, 'months' => [$month], 'amount_paid' => 1000, 'payment_method' => 'cash'], $this->admin->id);
    $this->actingAs($this->clerk)->get(route('school.fees.receipt', $theirs->id))->assertNotFound();
    $this->actingAs($this->clerk)->post(route('school.fees.cancel', $mine), ['cancel_reason' => 'x'])->assertForbidden();
});

test('the clerk does not see fee totals, reports or the fee sheet', function () {
    $this->actingAs($this->clerk)->get(route('school.fees.index'))->assertOk()->assertDontSee(bi("Today's collection"));
    $this->actingAs($this->admin)->get(route('school.fees.index'))->assertOk()->assertSee(bi("Today's collection"));

    $this->actingAs($this->clerk)->get(route('school.fees.reports.index'))->assertForbidden();
    $this->actingAs($this->clerk)->get(route('school.fees.sheet'))->assertForbidden();
});

test('the clerk home screen has no fee money and no campus or fee-report tiles', function () {
    $this->actingAs($this->clerk)->get('/admin')->assertOk()
        ->assertSee(bi('Students'))
        ->assertDontSee(bi('Fees this month'))
        ->assertDontSee(route('school.fees.reports.index'))
        ->assertDontSee(route('school.fees.sheet'))
        ->assertDontSee(route('school.campuses.index'));
});

test('the clerk student form fixes the campus and department and has no agreement date', function () {
    $this->actingAs($this->clerk)->get(route('school.students.create'))->assertOk()
        ->assertSee('<input type="hidden" name="campus_id" value="'.$this->campus->id.'">', false)
        ->assertSee('<input type="hidden" name="department_id" value="'.$this->school->id.'">', false)
        ->assertDontSee('name="campus_id" class', false)
        ->assertDontSee('agreement_date', false);
});

test('a school student gets a section of the chosen class', function () {
    $sectionA = Modules\SchoolManagement\Models\Section::factory()->create(['campus_id' => $this->campus->id, 'class_id' => $this->schoolClass->id, 'name' => 'Section A']);
    $otherClass = SchoolClass::factory()->create(['campus_id' => $this->campus->id, 'department_id' => $this->school->id]);
    $sectionB = Modules\SchoolManagement\Models\Section::factory()->create(['campus_id' => $this->campus->id, 'class_id' => $otherClass->id]);

    $this->actingAs($this->clerk)->get(route('school.students.create'))->assertOk()
        ->assertSee('id="section-field"', false)
        ->assertSee('data-class="'.$this->schoolClass->id.'"', false);

    $form = fn (string $no, int $section) => [
        'student_name' => 'Sectioned', 'campus_id' => $this->campus->id, 'class_id' => $this->schoolClass->id, 'section_id' => $section,
        'admission_no' => $no, 'admission_date' => now()->toDateString(), 'monthly_fee' => 800,
        'enrollment_status' => 'enrolled', 'residential_status' => 'non_resident', 'food_at_madrasa' => 0,
        'student_image' => UploadedFile::fake()->create('p.jpg', 10, 'image/jpeg'),
    ];

    $this->actingAs($this->clerk)->post(route('school.students.store'), $form('27101', $sectionB->id))->assertSessionHasErrors('section_id');
    $this->actingAs($this->clerk)->post(route('school.students.store'), $form('27102', $sectionA->id))->assertSessionHasNoErrors();

    expect(Student::where('admission_no', '27102')->sole()->section_id)->toBe($sectionA->id);
});

test('the class decides whether a student is a school student', function () {
    // Older records: the student's own department field is empty or wrong.
    $this->pupil->update(['department_id' => null]);
    $this->hafiz->update(['department_id' => $this->school->id]);

    $this->actingAs($this->clerk)->getJson(route('school.students.data'))
        ->assertOk()->assertSee('School Pupil')->assertDontSee('Hifz Talib');
    $this->actingAs($this->clerk)->getJson(route('school.fees.search-student', ['q' => 'Talib']))->assertOk()->assertDontSee('Hifz Talib');
    $this->actingAs($this->clerk)->get(route('school.students.show', $this->hafiz->id))->assertNotFound();
});

test('a school clerk without a department sees no students', function () {
    CampusUser::where('user_id', $this->clerk->id)->update(['department_id' => null]);

    $this->actingAs($this->clerk)->getJson(route('school.students.data'))
        ->assertOk()->assertDontSee('School Pupil')->assertDontSee('Hifz Talib');
});

test('the class sets the department when the admin saves a student', function () {
    $this->actingAs($this->admin)->post(route('school.students.store'), [
        'student_name' => 'Mixed', 'campus_id' => $this->campus->id, 'department_id' => $this->hifz->id, 'class_id' => $this->schoolClass->id,
        'admission_no' => '27201', 'admission_date' => now()->toDateString(), 'monthly_fee' => 800,
        'enrollment_status' => 'enrolled', 'residential_status' => 'non_resident', 'food_at_madrasa' => 0,
        'student_image' => UploadedFile::fake()->create('p.jpg', 10, 'image/jpeg'),
    ])->assertSessionHasNoErrors();

    expect(Student::where('admission_no', '27201')->sole()->department_id)->toBe($this->school->id);

    $this->actingAs($this->admin)->get(route('school.students.create'))->assertOk()
        ->assertSee('data-campus="'.$this->campus->id.'" data-department="'.$this->school->id.'"', false);
});
