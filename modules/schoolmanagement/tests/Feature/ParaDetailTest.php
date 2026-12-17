<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SchoolManagement\Models\HifzExam;
use Modules\SchoolManagement\Models\HifzExamSubject;
use Modules\SchoolManagement\Models\Student;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(VerifyCsrfToken::class);
    $perms = ['school_student.view', 'school_student.edit', 'school_exam.view', 'school_exam.marks', 'school_exam.manage', 'school_hifz.view', 'school_hifz.record'];
    foreach ($perms as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']));
    $this->admin->givePermissionTo($perms);

    $this->detail = 'سولہویں پارے کا پاؤ';
    $this->student = Student::factory()->create(['enrollment_status' => 'enrolled', 'para_quantity' => 15, 'para_detail' => $this->detail]);
    $this->exam = HifzExam::create(['name' => 'سہ ماہی', 'exam_date' => '2026-12-10']);
    $this->save = fn (array $data) => $this->actingAs($this->admin)->patchJson(route('school.hifz-exams.rows.save', [$this->exam->id, $this->student->id]), $data);
    $this->marks = fn () => ['marks' => HifzExamSubject::query()->pluck('id')->mapWithKeys(fn ($id, $i) => [$id => $i === 0 ? [10, 10, 10] : [5]])->all()];
});

test('the detail is saved with the number of paras and shown in the list', function () {
    $url = route('school.students.para-quantity.update', $this->student);

    $this->actingAs($this->admin)->patchJson($url, ['para_quantity' => 16, 'para_detail' => 'نصف'])
        ->assertOk()->assertJson(['para_quantity' => 16, 'para_detail' => 'نصف']);
    $this->actingAs($this->admin)->getJson(route('school.students.data'))->assertJsonPath('data.0.para_detail', 'نصف');
    $this->actingAs($this->admin)->patchJson($url, ['para_quantity' => 16, 'para_detail' => str_repeat('ا', 101)])->assertJsonValidationErrors('para_detail');
});

test('the exam takes the detail from the student and keeps its own copy', function () {
    ($this->save)(($this->marks)())->assertOk()->assertJsonPath('row.paras', 15)->assertJsonPath('row.para_detail', $this->detail);

    $this->student->update(['para_quantity' => 18, 'para_detail' => 'نیا']);
    ($this->save)(['gardan' => true])->assertJsonPath('row.paras', 15)->assertJsonPath('row.para_detail', $this->detail);
});

test('a detail written on the marks screen also reaches the student', function () {
    ($this->save)(['para_detail' => 'نصف'])->assertOk()->assertJsonPath('row.para_detail', 'نصف')->assertJsonPath('row.paras', 15);
    expect($this->student->fresh()->para_detail)->toBe('نصف')->and((float) $this->student->fresh()->para_quantity)->toBe(15.0);

    // An older exam leaves the student alone.
    HifzExam::create(['name' => 'بعد', 'exam_date' => '2027-03-01']);
    ($this->save)(['para_detail' => 'ربع'])->assertJsonPath('row.para_detail', 'ربع');
    expect($this->student->fresh()->para_detail)->toBe('نصف');
});

test('a new number of paras drops the old detail', function () {
    ($this->save)(['paras' => 17])->assertOk()->assertJsonPath('row.para_detail', null);
    expect($this->student->fresh()->para_detail)->toBeNull();
});

test('every hifz screen and printout shows the detail', function () {
    ($this->save)(($this->marks)())->assertOk();
    $exam = $this->exam->id;

    foreach ([
        route('school.hifz-exams.print', $exam),
        route('school.hifz-exams.print', [$exam, 'report' => 'classes']),
        route('school.hifz-exams.cards', $exam),
        route('school.hifz-exams.card', [$exam, $this->student->id]),
        route('school.hifz.student', $this->student->id),
        route('school.hifz.index', ['class_id' => $this->student->class_id]),
        ...array_map(fn ($sheet) => route('school.hifz-exams.sheets', [$exam, 'sheet' => $sheet, 'type' => $sheet]), ['exam', 'entry', 'seating']),
    ] as $url) {
        $html = $this->actingAs($this->admin)->get($url)->assertOk()->getContent();
        expect(str_contains($html, $this->detail))->toBeTrue("No detail on {$url}");
    }
});
