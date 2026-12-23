<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SchoolManagement\Models\Campus;
use Modules\SchoolManagement\Models\CampusUser;
use Modules\SchoolManagement\Models\Department;
use Modules\SchoolManagement\Models\Exam;
use Modules\SchoolManagement\Models\SchoolClass;
use Modules\SchoolManagement\Models\Section;
use Modules\SchoolManagement\Models\Student;
use Modules\SchoolManagement\Models\Teacher;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(VerifyCsrfToken::class);

    $groups = ['school_campus', 'school_department', 'school_class', 'school_section', 'school_teacher', 'school_student'];
    $perms = collect($groups)->flatMap(fn ($g) => ["$g.view", "$g.create", "$g.edit", "$g.delete"])
        ->merge(['school_exam.view', 'school_exam.marks', 'school_exam.manage', 'school_hifz.view'])->all();
    foreach ($perms as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }

    $this->own = Campus::factory()->create(['name' => 'Own Campus']);
    $this->other = Campus::factory()->create(['name' => 'Other Campus']);

    $this->staff = User::factory()->create();
    $this->staff->givePermissionTo($perms);
    CampusUser::create(['campus_id' => $this->own->id, 'user_id' => $this->staff->id, 'role_type' => 'main_manager', 'is_active' => true]);

    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']));
    $this->admin->givePermissionTo($perms);

    // A record of each kind in the other campus.
    $this->dept = Department::factory()->create(['campus_id' => $this->other->id]);
    $this->class = SchoolClass::factory()->create(['campus_id' => $this->other->id, 'department_id' => $this->dept->id]);
    $this->section = Section::factory()->create(['campus_id' => $this->other->id, 'class_id' => $this->class->id]);
    $this->teacher = Teacher::factory()->create(['campus_id' => $this->other->id]);
    $this->student = Student::factory()->create(['campus_id' => $this->other->id, 'class_id' => $this->class->id, 'student_image' => 'a.jpg']);
    $this->exam = Exam::factory()->create(['campus_id' => $this->other->id, 'class_id' => $this->class->id]);
});

test('campus staff cannot open records of the other campus', function (string $route, string $key) {
    $this->actingAs($this->staff)->get(route($route, $this->{$key}->id))->assertNotFound();
    $this->actingAs($this->admin)->get(route($route, $this->{$key}->id))->assertOk();
})->with([
    'department' => ['school.departments.show', 'dept'],
    'department edit' => ['school.departments.edit', 'dept'],
    'class' => ['school.classes.show', 'class'],
    'class edit' => ['school.classes.edit', 'class'],
    'section' => ['school.sections.show', 'section'],
    'section edit' => ['school.sections.edit', 'section'],
    'teacher' => ['school.teachers.show', 'teacher'],
    'teacher edit' => ['school.teachers.edit', 'teacher'],
    'student' => ['school.students.show', 'student'],
    'student edit' => ['school.students.edit', 'student'],
    'exam marks' => ['school.exams.marks', 'exam'],
    'exam results' => ['school.exams.results', 'exam'],
    'hifz progress' => ['school.hifz.student', 'student'],
]);

test('campus staff cannot open or change the other campus itself', function () {
    $this->actingAs($this->staff)->get(route('school.campuses.edit', $this->other->id))->assertNotFound();
    $this->actingAs($this->staff)->get(route('school.campuses.show', $this->other->id))->assertForbidden();
    $this->actingAs($this->staff)->put(route('school.campuses.update', $this->other->id), ['name' => 'Hacked', 'code' => 'X1', 'status' => 'active'])->assertNotFound();

    expect($this->other->fresh()->name)->toBe('Other Campus');
});

test('campus staff cannot change or delete records of the other campus', function () {
    $this->actingAs($this->staff)->put(route('school.departments.update', $this->dept->id), ['campus_id' => $this->own->id, 'name' => 'Moved', 'status' => 'active'])->assertNotFound();
    $this->actingAs($this->staff)->delete(route('school.classes.destroy', $this->class->id))->assertNotFound();
    $this->actingAs($this->staff)->delete(route('school.sections.destroy', $this->section->id))->assertNotFound();
    $this->actingAs($this->staff)->delete(route('school.teachers.destroy', $this->teacher->id))->assertNotFound();
    $this->actingAs($this->staff)->delete(route('school.students.destroy', $this->student->id))->assertNotFound();
    $this->actingAs($this->staff)->patchJson(route('school.students.para-quantity.update', $this->student->id), ['para_quantity' => 5])->assertNotFound();
    $this->actingAs($this->staff)->delete(route('school.exams.destroy', $this->exam->id))->assertNotFound();

    expect($this->dept->fresh()->name)->not->toBe('Moved')
        ->and(SchoolClass::find($this->class->id))->not->toBeNull()
        ->and(Section::find($this->section->id))->not->toBeNull()
        ->and(Teacher::find($this->teacher->id))->not->toBeNull()
        ->and(Student::find($this->student->id))->not->toBeNull()
        ->and(Exam::find($this->exam->id))->not->toBeNull();
});

test('whatever campus is sent, campus staff save to their own campus', function () {
    $this->actingAs($this->staff)->post(route('school.departments.store'), ['campus_id' => $this->other->id, 'name' => 'Hifz Own', 'status' => 'active'])
        ->assertSessionHasNoErrors();

    expect(Department::where('name', 'Hifz Own')->value('campus_id'))->toBe($this->own->id);
});

test('campus staff cannot pick a class or department of the other campus', function () {
    $this->actingAs($this->staff)->post(route('school.classes.store'), ['department_id' => $this->dept->id, 'name' => 'C1', 'status' => 'active'])
        ->assertSessionHasErrors('department_id');
    $this->actingAs($this->staff)->post(route('school.sections.store'), ['class_id' => $this->class->id, 'name' => 'A', 'capacity' => 30, 'status' => 'active'])
        ->assertSessionHasErrors('class_id');
    $this->actingAs($this->staff)->post(route('school.exams.store'), ['class_id' => $this->class->id, 'name' => 'Annual'])
        ->assertSessionHasErrors('class_id');
    $this->actingAs($this->staff)->post(route('school.students.store'), ['class_id' => $this->class->id, 'student_name' => 'X'])
        ->assertSessionHasErrors('class_id');

    // The admin may use any campus.
    $this->actingAs($this->admin)->post(route('school.sections.store'), ['campus_id' => $this->other->id, 'class_id' => $this->class->id, 'name' => 'B', 'capacity' => 30, 'status' => 'active'])
        ->assertSessionHasNoErrors();
});

test('the campus field is a choice for the admin only', function () {
    $this->actingAs($this->staff)->get(route('school.departments.create'))->assertOk()
        ->assertDontSee('id="campus_id"', false)->assertSee('Own Campus')->assertDontSee('Other Campus');
    $this->actingAs($this->admin)->get(route('school.departments.create'))->assertOk()
        ->assertSee('id="campus_id"', false)->assertSee('Other Campus');
});

test('the campus menu item and home tile are for the admin only', function () {
    $campuses = 'href="' . route('school.campuses.index') . '"';

    foreach ([route('school.students.index'), route('admin.home')] as $page) {
        $this->actingAs($this->staff)->get($page)->assertOk()->assertDontSee($campuses, false);
        $this->actingAs($this->admin)->get($page)->assertOk()->assertSee($campuses, false);
    }
});
