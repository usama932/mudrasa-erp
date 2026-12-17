<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Modules\SchoolManagement\Models\Student;
use Spatie\Permission\Models\Permission;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    foreach (['school_student.view', 'school_student.edit'] as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
    $this->viewer = User::factory()->create();
    $this->viewer->givePermissionTo(['school_student.view', 'school_student.edit']);

    Storage::disk('public')->put('school/students/photos/a.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    $this->student = Student::factory()->create(['student_image' => 'school/students/photos/a.png']);
});

test('the photo opens without a public storage link', function () {
    $response = $this->actingAs($this->viewer)->get($this->student->photoUrl())->assertOk()->assertHeader('Content-Type', 'image/png');

    expect($response->streamedContent())->toBe(Storage::disk('public')->get('school/students/photos/a.png'));
});

test('only users who can see students get the photo', function () {
    $this->actingAs(User::factory()->create())->get($this->student->photoUrl())->assertForbidden();
});

test('a missing photo gives 404', function () {
    $this->student->update(['student_image' => 'school/students/photos/gone.png']);
    $this->actingAs($this->viewer)->get($this->student->photoUrl())->assertNotFound();

    $this->student->update(['student_image' => null]);
    expect($this->student->photoUrl())->toBeNull();
    $this->actingAs($this->viewer)->get(route('school.students.photo', $this->student->id))->assertNotFound();
});

test('the list, profile and edit form use the photo link', function () {
    $url = $this->student->photoUrl();

    $this->actingAs($this->viewer)->getJson(route('school.students.data'))->assertOk()->assertJsonPath('data.0.photo_url', $url);
    foreach (['show', 'edit'] as $page) {
        $this->actingAs($this->viewer)->get(route("school.students.{$page}", $this->student->id))->assertOk()->assertSee($url);
    }
});
