<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SchoolManagement\Models\Student;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(VerifyCsrfToken::class);

    $permissions = [
        'school_student.view', 'school_student.create', 'school_student.edit', 'school_teacher.create',
        'school_exam.view', 'school_exam.manage', 'school_attendance.view', 'school_attendance.mark',
        'school_hifz.view', 'school_hifz.record', 'school_accounts.view', 'school_accounts.entry',
    ];
    foreach ($permissions as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']));
    $this->admin->givePermissionTo($permissions);
});

test('every date on the student form is shown as dd/mm/yyyy', function () {
    $student = Student::factory()->create(['date_of_birth' => '2015-03-05']);

    foreach ([route('school.students.create'), route('school.students.edit', $student->id)] as $url) {
        $html = $this->actingAs($this->admin)->get($url)->assertOk()->getContent();

        expect($html)->not->toContain('type="date"')
            ->and(substr_count($html, 'placeholder="dd/mm/yyyy"'))->toBe(4)
            ->and(substr_count($html, 'altFormat'))->toBe(4);
    }

    // The underlying value stays Y-m-d; only the visible field is formatted.
    expect($html)->toContain('value="2015-03-05"');
});

test('other screens use the dd/mm/yyyy picker instead of the browser date field', function (string $route, int $pickers) {
    $html = $this->actingAs($this->admin)->get(route($route))->assertOk()->getContent();

    expect($html)->not->toContain('type="date"')
        ->and(substr_count($html, 'placeholder="dd/mm/yyyy"'))->toBe($pickers);
})->with([
    'record leaving popup' => ['school.students.index', 1],
    'teacher form' => ['school.teachers.create', 1],
    'exams' => ['school.exams.index', 2],
    'attendance' => ['school.attendance.index', 1],
    'hifz' => ['school.hifz.index', 1],
    'hifz exam popup' => ['school.hifz-exams.index', 1],
    'day book' => ['school.accounts.vouchers.index', 2],
    'new voucher' => ['school.accounts.vouchers.create', 1],
]);

test('the student list and profile show dates as dd/mm/yyyy', function () {
    $student = Student::factory()->create(['admission_date' => '2026-03-05', 'status' => true]);

    $this->actingAs($this->admin)->getJson(route('school.students.data'))->assertOk()->assertJsonFragment(['admission_date' => '05/03/2026']);
    $this->actingAs($this->admin)->get(route('school.students.show', $student->id))->assertOk()->assertSee('05/03/2026');
});

test('the student form fills the age from the date of birth', function () {
    $this->actingAs($this->admin)->get(route('school.students.create'))->assertOk()
        ->assertSee('id="age"', false)
        ->assertSee("dobInput.addEventListener('change', fillAge)", false);
});

test('the profile always shows the age worked out from the date of birth', function (?string $dob, ?int $saved, string $shown) {
    $this->travelTo('2026-12-17');
    $student = Student::factory()->create(['date_of_birth' => $dob, 'age' => $saved]);

    $this->actingAs($this->admin)->get(route('school.students.show', $student->id))->assertOk()
        ->assertSeeInOrder(['Age</dt>', $shown . '</dd>'], false);

    expect($student->fresh()->currentAge())->toBe($shown === '—' ? null : (int) $shown);
})->with([
    'outdated saved age is ignored' => ['2016-12-17', 7, '10 years'],
    'birthday still to come' => ['2016-12-18', 7, '9 years'],
    'no date of birth uses the saved age' => [null, 8, '8 years'],
    'nothing known' => [null, null, '—'],
    'under one year' => ['2026-11-17', null, '—'],
]);

test('the edit form shows the same calculated age as the profile', function (?string $dob, ?int $saved, string $value) {
    $this->travelTo('2026-12-17');
    $student = Student::factory()->create(['date_of_birth' => $dob, 'age' => $saved]);

    $html = $this->actingAs($this->admin)->get(route('school.students.edit', $student->id))->assertOk()->getContent();

    expect($html)->toMatch('/id="age"\s+value="' . $value . '"/');
})->with([
    'outdated saved age is ignored' => ['2016-12-17', 7, '10'],
    'no date of birth uses the saved age' => [null, 8, '8'],
    'under one year' => ['2026-11-17', null, ''],
]);

test('the form script starts with the form, which x-card adds to the page late', function () {
    $this->actingAs($this->admin)->get(route('school.students.create'))->assertOk()
        ->assertSee('x-init="schoolStudentForm()"', false)
        ->assertSee('window.schoolStudentForm = function', false);
});
