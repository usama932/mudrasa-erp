<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\SchoolManagement\Models\FeePayment;
use Modules\SchoolManagement\Models\Student;
use Modules\SchoolManagement\Models\Teacher;
use Modules\SchoolManagement\Services\FeeService;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(VerifyCsrfToken::class);

    foreach (['user.view', 'user.delete'] as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
    $role = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
    $role->givePermissionTo('user.view');
    $this->admin = User::factory()->create();
    $this->admin->assignRole($role);
});

test('the admin role may delete users after the migration', function () {
    $plain = User::factory()->create();
    Role::findByName('Admin', 'web')->revokePermissionTo('user.delete');
    expect($this->admin->fresh()->can('user.delete'))->toBeFalse();

    (require base_path('database/migrations/2026_12_29_000001_grant_user_delete_to_admin_role.php'))->up();
    app(Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

    $this->actingAs($this->admin->fresh())->delete(route('admin.users.destroy', $plain->id))->assertRedirect();
    expect(User::find($plain->id))->toBeNull();
});

test('a user who collected fees or is a teacher is not deleted', function () {
    (require base_path('database/migrations/2026_12_29_000001_grant_user_delete_to_admin_role.php'))->up();
    app(Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

    $clerk = User::factory()->create();
    $student = Student::factory()->create(['monthly_fee' => 1000, 'admission_date' => now()->startOfMonth()]);
    app(FeeService::class)->collect(['student_id' => $student->id, 'months' => [now()->format('Y-m')], 'amount_paid' => 1000, 'payment_method' => 'cash'], $clerk->id);

    $this->actingAs($this->admin)->from(route('admin.users.index'))->delete(route('admin.users.destroy', $clerk->id))
        ->assertRedirect(route('admin.users.index'))->assertSessionHas('error');
    expect(User::find($clerk->id))->not->toBeNull()
        ->and(FeePayment::where('collected_by', $clerk->id)->count())->toBe(1);

    $teacher = Teacher::factory()->create();
    $this->actingAs($this->admin)->delete(route('admin.users.destroy', $teacher->user_id))->assertSessionHas('error');
    expect(Teacher::find($teacher->id))->not->toBeNull();
});

test('the users list explains why a fee collector is not deleted', function () {
    (require base_path('database/migrations/2026_12_29_000001_grant_user_delete_to_admin_role.php'))->up();
    app(Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

    $clerk = User::factory()->create();
    $plain = User::factory()->create();
    $student = Student::factory()->create(['monthly_fee' => 1000, 'admission_date' => now()->startOfMonth()]);
    app(FeeService::class)->collect(['student_id' => $student->id, 'months' => [now()->format('Y-m')], 'amount_paid' => 1000, 'payment_method' => 'cash'], $clerk->id);

    $this->actingAs($this->admin->fresh());
    Livewire\Livewire::test(App\Livewire\Datatable\UserDatatable::class)
        ->call('deleteItem', $clerk->id)
        ->assertDispatched('notify', fn ($name, $params) => ($params[0]['variant'] ?? null) === 'error'
            && str_contains($params[0]['message'] ?? '', bi('This user has collected fees or is a teacher, so deleting would erase those records. Make them inactive under Staff instead.')))
        ->call('deleteItem', $plain->id)
        ->assertDispatched('notify', fn ($name, $params) => ($params[0]['variant'] ?? null) === 'success');

    expect(User::find($clerk->id))->not->toBeNull()->and(User::find($plain->id))->toBeNull();
});
