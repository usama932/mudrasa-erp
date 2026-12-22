<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\SchoolManagement\Models\AdmissionApplication;
use Modules\SchoolManagement\Models\Campus;
use Modules\SchoolManagement\Models\CampusUser;
use Modules\SchoolManagement\Models\WebsitePhoto;
use Modules\SchoolManagement\Models\WebsitePost;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(VerifyCsrfToken::class);
    Storage::fake('public');

    $perms = ['school_website.manage', 'school_admission.view', 'school_admission.manage'];
    foreach ($perms as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']));
    $this->admin->givePermissionTo($perms);

    $this->campus = Campus::factory()->create(['name' => 'Campus 1', 'status' => 'active']);
    config(['receipt.branches' => [
        ['label' => 'کیمپس 1', 'name' => 'جامع مسجد عثمانیہ', 'address' => '20-HC، واہ کینٹ', 'phone' => '051-4623544'],
    ]]);

    $this->application = fn (array $extra = []) => array_merge([
        'program' => 'hifz', 'campus_id' => $this->campus->id, 'student_name' => 'محمد علی', 'father_name' => 'عبد اللہ',
        'phone' => '0300-1234567', 'para_quantity' => 3,
    ], $extra);
});

test('every public page opens in urdu without logging in', function (string $route, array $params = []) {
    $this->get(route($route, $params))->assertOk()
        ->assertSee('<html lang="ur" dir="rtl">', false)
        ->assertSee('<link rel="canonical"', false)
        ->assertSee('og:title', false)
        ->assertSee('application/ld+json', false);
})->with([
    'home' => ['website.home'],
    'about' => ['website.about'],
    'programs' => ['website.programs'],
    'hifz' => ['website.program', ['program' => 'hifz']],
    'gardan' => ['website.program', ['program' => 'gardan']],
    'tarjuma' => ['website.program', ['program' => 'tarjuma']],
    'hifz and matric' => ['website.program', ['program' => 'hifz-matric']],
    'rules' => ['website.rules'],
    'campuses' => ['website.campuses'],
    'gallery' => ['website.gallery'],
    'news' => ['website.news'],
    'contact' => ['website.contact'],
    'admission' => ['website.admission'],
]);

test('the home page shows the three programmes, the campus and live numbers', function () {
    \Modules\SchoolManagement\Models\Student::factory()->count(2)->create(['enrollment_status' => 'enrolled']);

    $this->get(route('website.home'))->assertOk()
        ->assertSee('حفظِ قرآن')->assertSee('گردان')->assertSee('ترجمۃ القرآن')->assertSee('6 سالہ حفظ و میٹرک پروگرام')
        ->assertSee('قاری محمد امین صاحب')->assertSee('0302-5184494')->assertSee('شعبۂ حفظ کی 10 جماعتیں')
        ->assertSee('جامع مسجد عثمانیہ')->assertSee('051-4623544')
        ->assertSee('زیرِ تعلیم طلباء');
});

test('an unknown programme is not found', function () {
    $this->get('/programs/fiqh')->assertNotFound();
});

test('a parent can apply online and the madrasa sees it', function () {
    $this->post(route('website.admission.store'), ($this->application)())
        ->assertRedirect(route('website.admission'))
        ->assertSessionHas('applied');

    $application = AdmissionApplication::sole();
    expect($application->status)->toBe('new')->and($application->campus_id)->toBe($this->campus->id);

    $this->actingAs($this->admin)->get(route('school.admissions.index'))->assertOk()->assertSee('محمد علی');
    $this->actingAs($this->admin)->get(route('school.admissions.show', $application->id))->assertOk()->assertSee('0300-1234567');
    $this->actingAs($this->admin)->patch(route('school.admissions.update', $application->id), ['status' => 'contacted', 'notes' => 'کل آئیں گے'])
        ->assertRedirect();

    expect($application->fresh()->status)->toBe('contacted');
});

test('the admission form checks what is sent and stops bots', function () {
    $this->post(route('website.admission.store'), ($this->application)(['program' => 'fiqh', 'phone' => 'abc', 'student_name' => '']))
        ->assertSessionHasErrors(['program', 'phone', 'student_name']);
    $this->post(route('website.admission.store'), ($this->application)(['website' => 'http://spam']))
        ->assertSessionHasErrors('website');

    expect(AdmissionApplication::count())->toBe(0);
});

test('a closed admission form takes no applications', function () {
    config(['settings.website_admissions_open' => '0']);

    $this->get(route('website.admission'))->assertOk()->assertSee('فی الحال داخلے بند ہیں')->assertDontSee('name="student_name"', false);
    $this->post(route('website.admission.store'), ($this->application)())->assertForbidden();
});

test('campus staff see applications of their own campus only', function () {
    $other = Campus::factory()->create();
    AdmissionApplication::factory()->create(['campus_id' => $other->id, 'student_name' => 'Other Campus Kid']);
    AdmissionApplication::factory()->create(['campus_id' => $this->campus->id, 'student_name' => 'Own Campus Kid']);

    $staff = User::factory()->create();
    $staff->givePermissionTo('school_admission.view');
    CampusUser::create(['campus_id' => $this->campus->id, 'user_id' => $staff->id, 'role_type' => 'assistant_manager', 'is_active' => true]);

    $this->actingAs($staff)->get(route('school.admissions.index'))->assertOk()->assertSee('Own Campus Kid')->assertDontSee('Other Campus Kid');
    $this->actingAs($staff)->get(route('school.website.posts.index'))->assertForbidden();
});

test('news is managed from the admin panel and only published news is public', function () {
    $this->actingAs($this->admin)->post(route('school.website.posts.store'), [
        'title' => 'سالانہ امتحان', 'body' => 'امتحانات اگلے ہفتے', 'published_on' => now()->toDateString(), 'is_published' => 1,
        'image' => UploadedFile::fake()->create('a.jpg', 50, 'image/jpeg'),
    ])->assertRedirect(route('school.website.posts.index'));

    $post = WebsitePost::sole();
    $draft = WebsitePost::factory()->draft()->create(['title' => 'Hidden draft']);
    $future = WebsitePost::factory()->create(['title' => 'Future news', 'published_on' => now()->addWeek()]);

    $this->get(route('website.news'))->assertOk()->assertSee('سالانہ امتحان')->assertDontSee('Hidden draft')->assertDontSee('Future news');
    $this->get(route('website.post', $post->id))->assertOk()->assertSee('امتحانات اگلے ہفتے');
    $this->get(route('website.post', $draft->id))->assertNotFound();
    $this->get(route('website.post', $future->id))->assertNotFound();
    $this->get($post->imageUrl())->assertOk();

    $this->actingAs($this->admin)->delete(route('school.website.posts.destroy', $post->id))->assertRedirect();
    expect(WebsitePost::find($post->id))->toBeNull()->and(Storage::disk('public')->exists($post->image))->toBeFalse();
});

test('photos are uploaded to the gallery and shown on the website', function () {
    $this->actingAs($this->admin)->post(route('school.website.photos.store'), [
        'photos' => [UploadedFile::fake()->create('1.jpg', 50, 'image/jpeg'), UploadedFile::fake()->create('2.png', 50, 'image/png')],
        'title' => 'تقریب',
    ])->assertRedirect(route('school.website.photos.index'));

    expect(WebsitePhoto::count())->toBe(2);
    $photo = WebsitePhoto::first();
    $this->get(route('website.gallery'))->assertOk()->assertSee($photo->imageUrl(), false);
    $this->get($photo->imageUrl())->assertOk();

    $this->actingAs($this->admin)->post(route('school.website.photos.store'), ['photos' => [UploadedFile::fake()->create('x.php', 5, 'text/x-php')]])
        ->assertSessionHasErrors('photos.0');
});

test('website settings change what the public sees', function () {
    $this->actingAs($this->admin)->put(route('school.website.settings.update'), [
        'website_admissions_open' => '1',
        'website_announcement' => 'نئے سال کے داخلے جاری ہیں',
        'website_head_name' => 'مولانا عبد الرحیم',
        'website_head_message' => 'قرآن سے محبت ہمارا مقصد ہے',
        'website_program_hifz' => "اوقات: صبح 7 بجے\nعمر: 6 سال سے زائد",
        'website_whatsapp' => '0300-1112233',
        'website_facebook' => 'not a link',
    ])->assertSessionHasErrors('website_facebook');

    $this->actingAs($this->admin)->put(route('school.website.settings.update'), [
        'website_admissions_open' => '1',
        'website_announcement' => 'نئے سال کے داخلے جاری ہیں',
        'website_head_name' => 'مولانا عبد الرحیم',
        'website_head_message' => 'قرآن سے محبت ہمارا مقصد ہے',
        'website_program_hifz' => "اوقات: صبح 7 بجے\nعمر: 6 سال سے زائد",
        'website_whatsapp' => '0300-1112233',
    ])->assertRedirect(route('school.website.settings'));

    // Settings are read from config; the service provider loads them on each request.
    foreach (\App\Models\Setting::pluck('option_value', 'option_name') as $key => $value) {
        config(['settings.' . $key => $value]);
    }

    $this->get(route('website.home'))->assertSee('نئے سال کے داخلے جاری ہیں')->assertSee('مولانا عبد الرحیم')->assertSee('wa.me/923001112233', false);
    $this->get(route('website.program', 'hifz'))->assertSee('اوقات: صبح 7 بجے')->assertSee('عمر: 6 سال سے زائد');
});

test('the sitemap lists the public pages', function () {
    $post = WebsitePost::factory()->create();

    $this->get(route('website.sitemap'))->assertOk()
        ->assertHeader('Content-Type', 'application/xml')
        ->assertSee(route('website.program', 'gardan'), false)
        ->assertSee(route('website.post', $post->id), false);
});

test('the admin pages open for the website manager', function (string $route) {
    $this->actingAs($this->admin)->get(route($route))->assertOk();
})->with(['school.website.settings', 'school.website.posts.index', 'school.website.posts.create', 'school.website.photos.index', 'school.admissions.index']);

test('the site root is the website, not a redirect to the admin', function () {
    expect(\App\Support\Facades\Hook::applyFilters(\App\Enums\Hooks\AdminFilterHook::ADMIN_SITE_ONLY, true))->toBeFalse();
});

test('the prospectus content is on the right pages', function () {
    $this->get(route('website.program', 'hifz'))->assertOk()
        ->assertSee('نصاب برائے شعبۂ حفظ')->assertSee('2.5 سالہ')->assertSee('48 ماہ')->assertSee('قاعدہ و ناظرہ')
        ->assertSee('"@type":"Course"', false)
        ->assertSee('"@type":"BreadcrumbList"', false);
    $this->get(route('website.program', 'hifz-matric'))->assertOk()
        ->assertSee('مقاصد و اغراض')->assertSee('پروگرام کے فوائد')->assertSee('فیڈرل بورڈ');
    $this->get(route('website.about'))->assertOk()
        ->assertSee('إِنَّا نَحْنُ نَزَّلْنَا الذِّكْرَ')->assertSee('1999ء')->assertSee('"foundingDate":"1999"', false);
    $this->get(route('website.rules'))->assertOk()
        ->assertSee('انٹری ٹیسٹ')->assertSee('عید الفطر')->assertSee('اسکائی بلیو');
});

test('a parent can apply for the six-year programme', function () {
    $this->post(route('website.admission.store'), ($this->application)(['program' => 'hifz-matric']))->assertSessionHasNoErrors();

    expect(AdmissionApplication::sole()->program)->toBe('hifz-matric');
});

test('after logging in, staff land on the admin dashboard, not the website', function () {
    config(['settings.auth_redirect_after_login' => '/']);
    $user = User::factory()->create(['password' => bcrypt('secret-pass-1')]);

    $this->post(route('login'), ['email' => $user->email, 'password' => 'secret-pass-1'])->assertRedirect('/admin');

    // A path that is not the website root is left as it is.
    expect(\App\Support\Facades\Hook::applyFilters(\App\Enums\Hooks\AuthFilterHook::LOGIN_REDIRECT_PATH, '/admin/school/fees'))->toBe('/admin/school/fees');
});

test('the website offers the dashboard when logged in and the login page otherwise', function () {
    $this->get(route('website.home'))->assertOk()
        ->assertSee('href="' . route('login') . '"', false)->assertDontSee('ڈیش بورڈ');

    $this->actingAs($this->admin)->get(route('website.home'))->assertOk()
        ->assertSee('href="' . route('admin.dashboard') . '"', false)->assertSee('ڈیش بورڈ')->assertDontSee('عملہ لاگ اِن');
});
