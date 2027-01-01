<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SchoolManagement\Models\Campus;
use Modules\SchoolManagement\Models\CampusUser;
use Modules\SchoolManagement\Models\HifzExam;
use Modules\SchoolManagement\Models\HifzExamCategory;
use Modules\SchoolManagement\Models\HifzExamSubject;
use Modules\SchoolManagement\Models\Student;
use Modules\SchoolManagement\Services\HifzExamPaperService;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(VerifyCsrfToken::class);

    foreach (['school_exam.marks', 'school_exam.manage'] as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']));
    $this->admin->givePermissionTo('school_exam.manage');

    $this->exam = HifzExam::create(['name' => 'سہ ماہی', 'exam_date' => '2026-12-10']);
    $this->cat = HifzExamCategory::query()->pluck('id', 'to_para');
    $this->sub = HifzExamSubject::query()->pluck('id', 'name');
    $this->put13 = fn (array $questions) => $this->putJson(route('school.hifz-exams.paper.update', $this->exam->id), ['category_id' => $this->cat[13], 'questions' => $questions]);
});

test('the paper has zabt with its questions, and one question each for tajweed and lehja', function () {
    HifzExamSubject::find($this->sub['ضبط'])->update(['questions' => [$this->cat[13] => 3, $this->cat[30] => 5]]);

    $papers = app(HifzExamPaperService::class)->papers($this->exam)->keyBy('category');
    $marks = fn (string $category) => collect($papers[$category]['subjects'])->mapWithKeys(fn ($s) => [$s['name'] => array_column($s['questions'], 'marks')])->all();

    expect($marks('1–13'))->toBe(['ضبط' => [17, 17, 16], 'تجوید' => [20], 'لہجہ' => [10]])
        ->and($marks('1–30'))->toBe(['ضبط' => [10, 10, 10, 10, 10], 'تجوید' => [20], 'لہجہ' => [10]])
        ->and($papers['1–13']['total'])->toBe(80);
});

test('questions are saved for one category', function () {
    $this->actingAs($this->admin);
    ($this->put13)([
        $this->sub['ضبط'] => ['پہلا سوال', 'دوسرا سوال', null, 'زائد سوال'],
        $this->sub['تجوید'] => ['قلقلہ کیا ہے'],
        $this->sub['حاضری'] => ['پرچے میں نہیں'],
    ])->assertOk();

    $paper = $this->exam->fresh()->paper;
    expect(array_keys($paper))->toBe([$this->cat[13]])
        ->and($paper[$this->cat[13]][$this->sub['ضبط']])->toBe(['پہلا سوال', 'دوسرا سوال', ''])
        ->and($paper[$this->cat[13]])->not->toHaveKey($this->sub['حاضری']);

    $this->get(route('school.hifz-exams.paper', $this->exam->id))->assertOk()->assertSee('hifzExamPaper(', false);
    $sheet = fn (int $to) => $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'exam', 'blank' => 1, 'category_id' => $this->cat[$to]]))->assertOk();
    $sheet(13)->assertSee('دوسرا سوال')->assertSee('قلقلہ کیا ہے')->assertDontSee('زائد سوال');
    $sheet(30)->assertDontSee('دوسرا سوال');
});

test('the exam sheet is printed for the students of the category and class', function () {
    $a = Student::factory()->create(['student_name' => 'Hamza', 'para_quantity' => 10, 'enrollment_status' => 'enrolled']);
    Student::factory()->create(['student_name' => 'Usman', 'para_quantity' => 10, 'enrollment_status' => 'enrolled']);
    Student::factory()->create(['student_name' => 'Bilal', 'para_quantity' => 25, 'enrollment_status' => 'enrolled']);

    $url = fn (array $query) => route('school.hifz-exams.sheets', [$this->exam->id, 'exam'] + $query);
    $this->actingAs($this->admin);
    $this->get($url(['category_id' => $this->cat[13]]))->assertOk()->assertSee('Hamza')->assertSee('Usman')->assertDontSee('Bilal');
    $this->get($url(['category_id' => $this->cat[13], 'class_id' => $a->class_id]))->assertSee('Hamza')->assertDontSee('Usman');
});

test('the setup screen chooses which subjects are on the paper', function () {
    $this->actingAs($this->admin)->putJson(route('school.hifz-exams.setup.update'), [
        'categories' => [['key' => 'a', 'from' => 1, 'to' => 30]],
        'subjects' => [
            ['name' => 'ضبط', 'total' => 50, 'source' => 'manual', 'in_paper' => true, 'questions' => ['a' => 2]],
            ['name' => 'ترجمہ', 'total' => 10, 'source' => 'manual', 'in_paper' => false],
        ],
    ])->assertOk();

    expect(array_column(app(HifzExamPaperService::class)->papers($this->exam)->first()['subjects'], 'name'))->toBe(['ضبط']);
});

test('only exam managers see the paper, and a both-campus paper is written by admin', function () {
    $teacher = User::factory()->create();
    $teacher->givePermissionTo('school_exam.marks');
    $this->actingAs($teacher)->get(route('school.hifz-exams.paper', $this->exam->id))->assertForbidden();
    $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'exam']))->assertForbidden();   // it carries the questions
    $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'entry']))->assertOk();
    ($this->put13)([$this->sub['ضبط'] => ['x']])->assertForbidden();

    $campus = Campus::factory()->create();
    $staff = User::factory()->create();
    $staff->givePermissionTo('school_exam.manage');
    CampusUser::create(['campus_id' => $campus->id, 'user_id' => $staff->id, 'role_type' => 'accounts_exam', 'is_active' => true, 'created_by' => $staff->id]);
    $this->actingAs($staff->fresh());
    ($this->put13)([$this->sub['ضبط'] => ['x']])->assertForbidden();

    $this->exam->update(['campus_id' => $campus->id]);
    ($this->put13)([$this->sub['ضبط'] => ['x']])->assertOk();

    $this->exam->update(['campus_id' => Campus::factory()->create()->id]);
    ($this->put13)([$this->sub['ضبط'] => ['y']])->assertNotFound();
});

test('the class exam sheet lists each class with an empty box for every subject', function () {
    $a = Student::factory()->create(['student_name' => 'Hamza', 'father_name' => 'Abdullah', 'para_quantity' => 10, 'para_detail' => 'گیارہویں کا نصف', 'enrollment_status' => 'enrolled']);
    Student::factory()->create(['student_name' => 'Bilal', 'para_quantity' => 25, 'enrollment_status' => 'enrolled']);

    $this->actingAs($this->admin);
    $html = $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'class', 'class_id' => $a->class_id]))->assertOk()
        ->assertSee('Hamza')->assertSee('Abdullah')->assertSee('گیارہویں کا نصف')->assertDontSee('Bilal')
        ->getContent();

    foreach (['ضبط', 'تجوید', 'لہجہ', 'گزشتہ جائزہ', 'حاضری', 'تربیتی نصاب', 'ترجمہ'] as $subject) {
        expect($html)->toContain('>' . $subject . '<small>');
    }

    // Teachers who enter marks may print it too.
    $teacher = User::factory()->create();
    $teacher->givePermissionTo('school_exam.marks');
    $this->actingAs($teacher)->get(route('school.hifz-exams.sheets', [$this->exam->id, 'class']))->assertOk();
});

test('the exam list links to the class exam sheet for teachers who enter marks', function () {
    $sheet = route('school.hifz-exams.sheets', [$this->exam->id, 'class']);

    $teacher = User::factory()->create();
    $teacher->givePermissionTo('school_exam.marks');
    $this->actingAs($teacher)->get(route('school.hifz-exams.index'))->assertOk()->assertSee($sheet, false);

    $viewer = User::factory()->create();
    $viewer->givePermissionTo('school_exam.view');
    $this->actingAs($viewer)->get(route('school.hifz-exams.index'))->assertOk()->assertDontSee($sheet, false);
});

test('an empty sheet says why: the exam belongs to a campus without students', function () {
    $empty = Campus::factory()->create(['name' => 'Empty Campus']);
    $exam = \Modules\SchoolManagement\Models\HifzExam::create(['name' => 'Annual', 'exam_date' => now()->toDateString(), 'campus_id' => $empty->id]);
    Student::factory()->create(['enrollment_status' => 'enrolled', 'para_quantity' => 5]);

    $this->actingAs($this->admin)->get(route('school.hifz-exams.sheets', [$exam->id, 'class']))->assertOk()
        ->assertSee('Empty Campus')->assertSee('All Campuses');
});

test('the setup screen gets the paras of enrolled students to count each category', function () {
    Student::factory()->create(['para_quantity' => 10, 'enrollment_status' => 'enrolled']);
    Student::factory()->create(['para_quantity' => null, 'enrollment_status' => 'enrolled']);
    Student::factory()->create(['para_quantity' => 25, 'enrollment_status' => 'left_self']);

    $html = $this->actingAs($this->admin)->get(route('school.hifz-exams.setup'))->assertOk()->getContent();

    expect($html)->toContain('hifzExamSetup(')
        ->and(substr_count($html, '\u0022paras\u0022:'))->toBe(2)   // left students are not counted
        ->and($html)->toContain('\u0022paras\u0022:10');
});

test('the examiner sheet does not show which class a student is in', function () {
    $class = \Modules\SchoolManagement\Models\SchoolClass::factory()->create(['name' => 'Secret Class Name']);
    Student::factory()->create(['student_name' => 'Hamza', 'class_id' => $class->id, 'campus_id' => $class->campus_id, 'para_quantity' => 10, 'enrollment_status' => 'enrolled']);

    $this->actingAs($this->admin);
    $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'exam']))->assertOk()
        ->assertSee('Hamza')->assertDontSee('Secret Class Name')->assertDontSee('<th>' . bi('Class') . '</th>', false);
    $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'exam', 'blank' => 1]))->assertOk()
        ->assertDontSee('<th>' . bi('Class') . '</th>', false);

    // The class teacher's sheets keep the class.
    $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'class']))->assertOk()->assertSee('Secret Class Name');
});

test('the examiner remarks sheet lists name and father name by category, without the class', function () {
    $class = \Modules\SchoolManagement\Models\SchoolClass::factory()->create(['name' => 'Secret Class Name']);
    foreach ([['Hamza', 'Bilal', 10], ['Umar', 'Usman', 25]] as [$name, $father, $paras]) {
        Student::factory()->create(['student_name' => $name, 'father_name' => $father, 'class_id' => $class->id, 'campus_id' => $class->campus_id, 'para_quantity' => $paras, 'enrollment_status' => 'enrolled']);
    }

    $teacher = User::factory()->create();
    $teacher->givePermissionTo('school_exam.marks');
    $this->actingAs($teacher);

    $html = $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'remarks']))->assertOk()
        ->assertSee(bi('Examiner Remarks Sheet'))->assertSee('Hamza')->assertSee('Bilal')->assertSee('Umar')->assertSee('Usman')
        ->assertDontSee('Secret Class Name')->getContent();
    // One page per category here, and three remark lines under every student.
    expect(substr_count($html, '<section class="page">'))->toBe(2)
        ->and(substr_count($html, '<div class="lines">'))->toBe(2)
        ->and(substr_count($html, '<div></div>'))->toBe(4);

    $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'remarks', 'category_id' => $this->cat[13]]))->assertOk()
        ->assertSee('Hamza')->assertDontSee('Umar');
    $this->actingAs($this->admin)->get(route('school.hifz-exams.paper', $this->exam->id))->assertOk()->assertSee(bi('Examiner Remarks Sheet'));
});

test('the remarks sheet puts the same students on each page as the exam sheet', function () {
    $class = \Modules\SchoolManagement\Models\SchoolClass::factory()->create();
    foreach (['Ali', 'Bakr', 'Dawood', 'Ehsan', 'Faisal', 'Ghazi'] as $name) {
        Student::factory()->create(['student_name' => $name, 'class_id' => $class->id, 'campus_id' => $class->campus_id, 'para_quantity' => 10, 'enrollment_status' => 'enrolled']);
    }
    $this->actingAs($this->admin);
    $pages = function (string $type) {
        $html = $this->get(route('school.hifz-exams.sheets', [$this->exam->id, $type]))->assertOk()->getContent();

        // The names on each student page, in order (the exam sheet's category cover page has none).
        return collect(explode('<section class="page', $html))->skip(1)
            ->map(fn ($page) => collect(['Ali', 'Bakr', 'Dawood', 'Ehsan', 'Faisal', 'Ghazi'])
                ->filter(fn ($n) => str_contains($page, '>' . $n . '<'))
                ->sortBy(fn ($n) => strpos($page, '>' . $n . '<'))->values()->all())
            ->filter()->values()->all();
    };

    expect($pages('remarks'))->toBe([['Ali', 'Bakr', 'Dawood', 'Ehsan'], ['Faisal', 'Ghazi']])
        ->and($pages('remarks'))->toBe($pages('exam'));
});

test('desk labels carry one seat number per student, running on through the categories', function () {
    $class = \Modules\SchoolManagement\Models\SchoolClass::factory()->create(['name' => 'Secret Class Name']);
    foreach ([['Ali', 25], ['Bakr', 5], ['Dawood', 8]] as [$name, $paras]) {
        Student::factory()->create(['student_name' => $name, 'father_name' => $name . ' Sr', 'class_id' => $class->id, 'campus_id' => $class->campus_id, 'para_quantity' => $paras, 'enrollment_status' => 'enrolled']);
    }
    $teacher = User::factory()->create();
    $teacher->givePermissionTo('school_exam.marks');
    $this->actingAs($teacher);

    $html = $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'labels']))->assertOk()
        ->assertSee(bi('Seat'))->assertSee('Ali Sr')->assertDontSee('Secret Class Name')->getContent();
    // Category 1–13 first (Bakr, Dawood), then 1–27 (Ali): seats 1, 2, 3, one category per page.
    expect(substr_count($html, '<section class="page">'))->toBe(2)
        ->and(preg_match_all('/<div class="seat"><span>[^<]+<\/span><strong>(\d+)<\/strong>/', $html, $m))->toBe(3)
        ->and($m[1])->toBe(['1', '2', '3'])
        ->and(strpos($html, '>Bakr<'))->toBeLessThan(strpos($html, '>Ali<'));

    // A print of one category keeps the seat numbers, and the seating list shows the same ones.
    $one = $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'labels', 'category_id' => $this->cat[27]]))->assertOk()->getContent();
    expect(preg_match_all('/<strong>(\d+)<\/strong>/', $one, $m))->toBe(1)->and($m[1])->toBe(['3']);
    $this->get(route('school.hifz-exams.sheets', [$this->exam->id, 'seating']))->assertOk()
        ->assertSee('<td class="num"><strong>3</strong></td>', false);
});
