<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Services;

use App\Services\SettingService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Modules\SchoolManagement\Models\AdmissionApplication;
use Modules\SchoolManagement\Models\Campus;
use Modules\SchoolManagement\Models\SchoolClass;
use Modules\SchoolManagement\Models\Student;
use Modules\SchoolManagement\Models\Teacher;
use Modules\SchoolManagement\Models\WebsitePhoto;
use Modules\SchoolManagement\Models\WebsitePost;

/**
 * Content of the public website: settings written in the admin panel, the
 * programmes, campuses and live numbers, plus news, photos and applications.
 */
class WebsiteService
{
    /** Text settings of the website, stored in the core settings table. */
    public const TEXT_SETTINGS = [
        'website_announcement', 'website_admissions_open', 'website_about',
        'website_head_name', 'website_head_title', 'website_head_message',
        'website_email', 'website_whatsapp', 'website_facebook', 'website_youtube', 'website_instagram',
        'website_office_hours',
        'website_program_hifz', 'website_program_gardan', 'website_program_tarjuma', 'website_program_hifz-matric',
    ];

    public function __construct(private readonly SettingService $settings)
    {
    }

    public function setting(string $key, ?string $default = null): ?string
    {
        $value = config('settings.' . $key);

        return filled($value) ? (string) $value : $default;
    }

    public function siteName(): string
    {
        return config('receipt.title_text') ?: (config('settings.app_name') ?: config('app.name'));
    }

    public function logo(): ?string
    {
        return config('settings.site_icon') ?: config('settings.site_logo_lite') ?: null;
    }

    /** Large photo at the top of the home page. */
    public function heroImage(): string
    {
        foreach (['images/auth/login-bg.jpg', 'images/hifz-exam/madrasa.jpg'] as $path) {
            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        return asset('images/default.svg');
    }

    public function admissionsOpen(): bool
    {
        return $this->setting('website_admissions_open', '1') === '1';
    }

    /**
     * The three programmes, each with the extra lines (timings, fees, ...) written in settings.
     *
     * @return array<string, array<string, mixed>>
     */
    public function programs(): array
    {
        $programs = config('schoolmanagement.website.programs', []);

        foreach ($programs as $slug => $program) {
            $details = (string) $this->setting('website_program_' . $slug, '');
            $programs[$slug]['slug'] = $slug;
            $programs[$slug]['details'] = array_values(array_filter(array_map('trim', preg_split('/\R/u', $details) ?: [])));
        }

        return $programs;
    }

    /**
     * Campuses as printed on the receipts (config/receipt.php), with the matching
     * database campus when its number is the same ("کیمپس 1" and "Campus 1").
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function campuses(): Collection
    {
        $dbCampuses = Campus::query()->where('status', 'active')->orderBy('name')->get(['id', 'name', 'phone', 'address']);
        $number = fn (string $name) => preg_replace('/\D+/u', '', $this->latinDigits($name));

        return collect((array) config('receipt.branches', []))->map(function (array $branch) use ($dbCampuses, $number) {
            $match = $dbCampuses->first(fn (Campus $c) => $number($c->name) !== '' && $number($c->name) === $number($branch['label'] ?? ''));
            $details = (array) config('schoolmanagement.website.campus_details.' . $number($branch['label'] ?? ''), []);

            return [
                'id' => $match?->id,
                'label' => $branch['label'] ?? $match?->name,
                'name' => $branch['name'] ?? '',
                // Keep codes such as "20-HC" and "A-Block" in their own order inside Urdu text.
                'address' => preg_replace('/[A-Za-z0-9][A-Za-z0-9\-]*(?:\s+[A-Za-z0-9][A-Za-z0-9\-]*)*/u', "\u{2066}$0\u{2069}", (string) ($branch['address'] ?? $match?->address)),
                'phone' => $branch['phone'] ?? $match?->phone,
                'mobile' => $details['mobile'] ?? null,
                'classes' => $details['classes'] ?? null,
                'map' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(($branch['name'] ?? '') . ' ' . ($branch['address'] ?? '')),
            ];
        })->values();
    }

    /**
     * Campuses an applicant can choose: database id => name shown to the public.
     *
     * @return array<int, string>
     */
    public function campusOptions(): array
    {
        $options = $this->campuses()->filter(fn ($c) => $c['id'])->mapWithKeys(fn ($c) => [$c['id'] => $c['label'] . ' — ' . $c['name']])->all();

        return $options ?: Campus::query()->where('status', 'active')->orderBy('name')->pluck('name', 'id')->all();
    }

    /**
     * Live numbers for the home page; a number that is still zero is left out.
     *
     * @return array<string, int>
     */
    public function stats(): array
    {
        return array_filter([
            'زیرِ تعلیم طلباء' => Student::query()->where('enrollment_status', 'enrolled')->count(),
            'حفظ مکمل کرنے والے' => Student::query()->where('enrollment_status', 'completed')->count(),
            'اساتذہ کرام' => Teacher::query()->count(),
            // Classes as given in the prospectus; the class table may hold only one campus yet.
            'حفظ کی جماعتیں' => (int) $this->campuses()->sum('classes') ?: SchoolClass::query()->count(),
            'کیمپس' => $this->campuses()->count(),
        ]);
    }

    /** @return Collection<int, WebsitePost> */
    public function latestPosts(int $limit): Collection
    {
        return WebsitePost::query()->visible()->latest('published_on')->latest('id')->limit($limit)->get();
    }

    /** @return Collection<int, WebsitePhoto> */
    public function photos(?int $limit = null): Collection
    {
        return WebsitePhoto::query()->orderBy('sort_order')->latest('id')->when($limit, fn ($q) => $q->limit($limit))->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function saveSettings(array $data): void
    {
        foreach (self::TEXT_SETTINGS as $key) {
            if (array_key_exists($key, $data)) {
                $this->settings->addSetting($key, (string) ($data[$key] ?? ''));
            }
        }
    }

    /**
     * @param  array{title: string, body: string, is_published?: bool, published_on: string, image?: ?UploadedFile, remove_image?: bool}  $data
     */
    public function savePost(?WebsitePost $post, array $data, ?int $userId): WebsitePost
    {
        $post ??= new WebsitePost(['created_by' => $userId]);
        $post->fill([
            'title' => $data['title'],
            'body' => $data['body'],
            'is_published' => (bool) ($data['is_published'] ?? false),
            'published_on' => $data['published_on'],
        ]);

        if (! empty($data['remove_image']) || ($data['image'] ?? null) instanceof UploadedFile) {
            $this->deleteFile($post->image);
            $post->image = null;
        }
        if (($data['image'] ?? null) instanceof UploadedFile) {
            $post->image = $data['image']->store('school/website/posts', 'public');
        }
        $post->save();

        return $post;
    }

    public function deletePost(WebsitePost $post): void
    {
        $this->deleteFile($post->image);
        $post->delete();
    }

    /**
     * @param  UploadedFile[]  $files
     */
    public function addPhotos(array $files, ?string $title): int
    {
        $next = (int) WebsitePhoto::query()->max('sort_order');
        foreach ($files as $file) {
            WebsitePhoto::create([
                'title' => $title,
                'image' => $file->store('school/website/photos', 'public'),
                'sort_order' => ++$next,
            ]);
        }

        return count($files);
    }

    public function deletePhoto(WebsitePhoto $photo): void
    {
        $this->deleteFile($photo->image);
        $photo->delete();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function apply(array $data): AdmissionApplication
    {
        return AdmissionApplication::create($data + ['status' => 'new']);
    }

    private function deleteFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    private function latinDigits(string $text): string
    {
        return strtr($text, ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9']);
    }
}
