<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\EnvWriter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(VerifyCsrfToken::class);
    $this->mock(EnvWriter::class)->shouldIgnoreMissing(); // never touch the real .env

    $role = Role::firstOrCreate(['name' => 'Superadmin', 'guard_name' => 'web']);
    $role->givePermissionTo(Permission::firstOrCreate(['name' => 'settings.edit', 'guard_name' => 'web']));
    $this->admin = User::factory()->create();
    $this->admin->assignRole($role);
});

test('the admin footer shows the site name and the footer text, not the framework credits', function () {
    config(['settings.app_name' => 'Madrasa Test', 'settings.footer_text' => 'All rights reserved by Test Owner']);

    $this->actingAs($this->admin)->get(route('admin.settings.index'))->assertOk()
        ->assertSee('Madrasa Test')
        ->assertSee('All rights reserved by Test Owner')
        ->assertDontSee('Made with')->assertDontSee('Laravel ' . Illuminate\Foundation\Application::VERSION);
});

test('the footer text is saved from the settings page', function () {
    $this->actingAs($this->admin)->post(route('admin.settings.store'), ['footer_text' => 'All rights reserved by Test Owner'])
        ->assertSessionHasNoErrors();

    expect(Setting::where('option_name', 'footer_text')->value('option_value'))->toBe('All rights reserved by Test Owner');
});
