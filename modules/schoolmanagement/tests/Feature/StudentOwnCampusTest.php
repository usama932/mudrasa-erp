<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\SchoolManagement\Models\Campus;
use Modules\SchoolManagement\Models\CampusUser;
use Modules\SchoolManagement\Models\SchoolClass;
use Modules\SchoolManagement\Models\Student;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(VerifyCsrfToken::class);
    Storage::fake('public');

    $perms = ['school_student.view', 'school_student.create', 'school_student.edit', 'school_teacher.create', 'school_class.create'];
    foreach ($perms as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
    $this->own = Campus::factory()->create(['name' => 'Own Campus']);
    $this->other = Campus::factory()->create(['name' => 'Other Campus']);

    $this->manager = User::factory()->create();
    $this->manager->assignRole(Role::firstOrCreate(['name' => 'campus_main_manager', 'guard_name' => 'web']));
    $this->manager->givePermissionTo($perms);
    CampusUser::create(['campus_id' => $this->own->id, 'user_id' => $this->manager->id, 'role_type' => 'main_manager', 'is_active' => true]);

    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']));
    $this->admin->givePermissionTo($perms);

    $this->form = fn (array $extra = []) => array_merge([
        'student_name' => 'Ali', 'admission_no' => '26999', 'admission_date' => '2026-10-01', 'monthly_fee' => 0,
        'class_id' => SchoolClass::factory()->create(['campus_id' => $this->own->id])->id,
        'enrollment_status' => 'enrolled', 'residential_status' => 'resident',
        'student_image' => UploadedFile::fake()->create('ali.jpg', 10, 'image/jpeg'),
    ], $extra);
});

test('a campus manager sees the own campus instead of a choice, and no section without sections', function () {
    foreach (['school.students.create', 'school.teachers.create', 'school.classes.create'] as $route) {
        $this->actingAs($this->manager)->get(route($route))->assertOk()
            ->assertSee('Own Campus')->assertDontSee('Other Campus')
            ->assertSee('<input type="hidden" name="campus_id" value="' . $this->own->id . '">', false)
            ->assertDontSee('id="campus_id"', false);
    }

    $this->actingAs($this->admin)->get(route('school.students.create'))->assertOk()
        ->assertSee('id="campus_id"', false)->assertSee('Other Campus')
        ->assertSee('<div id="section-field" style="display:none">', false)->assertDontSee('data-class=', false);
});

test('a student added by a campus manager goes to the own campus whatever is sent', function () {
    $this->actingAs($this->manager)->post(route('school.students.store'), ($this->form)())->assertSessionHasNoErrors();
    $this->actingAs($this->manager)->post(route('school.students.store'), ($this->form)(['admission_no' => '27000', 'campus_id' => $this->other->id]))->assertSessionHasNoErrors();

    expect(Student::pluck('campus_id')->unique()->all())->toBe([$this->own->id]);
});

test('a campus manager cannot open or change a student of the other campus', function () {
    $student = Student::factory()->create(['campus_id' => $this->other->id, 'student_image' => 'a.jpg']);

    $this->actingAs($this->manager)->get(route('school.students.edit', $student->id))->assertNotFound();
    $this->actingAs($this->manager)->put(route('school.students.update', $student->id), ($this->form)())->assertNotFound();

    expect($student->fresh()->campus_id)->toBe($this->other->id);
});

test('the admin still chooses the campus', function () {
    $this->actingAs($this->admin)->post(route('school.students.store'), ($this->form)())->assertSessionHasErrors('campus_id');
    $otherClass = SchoolClass::factory()->create(['campus_id' => $this->other->id]);
    $this->actingAs($this->admin)->post(route('school.students.store'), ($this->form)(['campus_id' => $this->other->id]))->assertSessionHasErrors('class_id');
    $this->actingAs($this->admin)->post(route('school.students.store'), ($this->form)(['campus_id' => $this->other->id, 'class_id' => $otherClass->id]))->assertSessionHasNoErrors();

    expect(Student::sole()->campus_id)->toBe($this->other->id);
});

test('saving a student keeps a section set earlier', function () {
    $student = Student::factory()->create(['campus_id' => $this->own->id, 'student_image' => 'a.jpg']);
    $section = $student->section_id;

    $this->actingAs($this->manager)->put(route('school.students.update', $student->id), ($this->form)(['student_image' => null]))->assertSessionHasNoErrors();

    expect($section)->not->toBeNull()->and($student->fresh()->section_id)->toBe($section);
});
