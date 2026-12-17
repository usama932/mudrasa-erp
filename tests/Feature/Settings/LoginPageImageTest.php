<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\EnvWriter;
use App\Services\ImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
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

/** Uploads go to a temporary public folder. */
function useTemporaryPublicPath(): string
{
    $path = storage_path('framework/testing/public-' . uniqid());
    File::ensureDirectoryExists($path);
    app()->usePublicPath($path);

    return $path;
}

test('settings has fields for the name, logos and login page image', function () {
    $page = $this->actingAs($this->admin)->get(route('admin.settings.index'))->assertOk();

    foreach (['app_name', 'site_logo_lite', 'site_logo_dark', 'site_icon', 'site_favicon', 'auth_login_background'] as $field) {
        $page->assertSee('name="' . $field . '"', false);
    }
});

test('the login page image can be uploaded and removed', function () {
    $public = useTemporaryPublicPath();

    $this->actingAs($this->admin)
        ->post(route('admin.settings.store'), ['auth_login_background' => UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg')])
        ->assertSessionHasNoErrors();

    $url = Setting::where('option_name', 'auth_login_background')->value('option_value');
    expect($url)->toContain('/uploads/settings/auth_login_background_')
        ->and(File::exists($public . parse_url($url, PHP_URL_PATH)))->toBeTrue();

    $this->actingAs($this->admin)
        ->deleteJson(route('admin.settings.remove-image'), ['option_key' => 'auth_login_background'])
        ->assertOk();
    expect(Setting::where('option_name', 'auth_login_background')->value('option_value'))->toBe('');

    File::deleteDirectory($public);
});

test('only an image is accepted for the login page', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.settings.store'), ['auth_login_background' => UploadedFile::fake()->create('shell.php', 5, 'text/x-php')])
        ->assertSessionHasErrors('auth_login_background');

    expect(Setting::where('option_name', 'auth_login_background')->exists())->toBeFalse();
});

test('the login page shows the chosen image', function () {
    config(['settings.auth_login_background' => 'http://localhost/uploads/settings/chosen.jpg']);

    $this->get(route('login'))->assertOk()->assertSee('uploads/settings/chosen.jpg');
});

test('images saved under an old address are shown from the present one', function () {
    $public = useTemporaryPublicPath();
    File::ensureDirectoryExists($public . '/uploads/settings');
    File::put($public . '/uploads/settings/logo_1.png', 'x');

    expect(ImageService::currentUrl('http://127.0.0.1:9000/uploads/settings/logo_1.png'))->toBe(asset('uploads/settings/logo_1.png'))
        ->and(ImageService::currentUrl('https://cdn.example.com/uploads/settings/other.png'))->toBe('https://cdn.example.com/uploads/settings/other.png')
        ->and(ImageService::currentUrl('Madrasa'))->toBe('Madrasa')
        ->and(ImageService::currentUrl(null))->toBeNull();

    File::deleteDirectory($public);
});
