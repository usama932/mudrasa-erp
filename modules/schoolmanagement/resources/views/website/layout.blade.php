{{--
    Layout of the public madrasa website (Urdu, right to left).
    Sections: title, description, image (social preview), content. Stack: scripts.
--}}
@php
    $site = app(\Modules\SchoolManagement\Services\WebsiteService::class);
    $siteName = $site->siteName();
    $logo = $site->logo();
    $titleImage = config('receipt.title_image');
    $titleImage = $titleImage && file_exists(public_path($titleImage)) ? asset($titleImage) : null;
    $campuses = $site->campuses();
    $phone = $campuses->pluck('phone')->filter()->first();
    $announcement = $site->setting('website_announcement');
    $socials = array_filter([
        'facebook' => $site->setting('website_facebook'),
        'youtube' => $site->setting('website_youtube'),
        'instagram' => $site->setting('website_instagram'),
    ]);
    $whatsapp = $site->setting('website_whatsapp');
    $email = $site->setting('website_email');
    $nav = [
        'website.home' => 'صفحۂ اوّل',
        'website.about' => 'تعارف',
        'website.programs' => 'شعبہ جات',
        'website.campuses' => 'کیمپس',
        'website.news' => 'خبریں',
        'website.gallery' => 'گیلری',
        'website.rules' => 'ضوابط',
        'website.contact' => 'رابطہ',
    ];
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle !== '' ? $pageTitle . ' | ' . $siteName : $siteName;
    $description = trim($__env->yieldContent('description')) ?: $siteName . ' واہ کینٹ: حفظِ قرآن، گردان، ترجمۃ القرآن اور 6 سالہ حفظ و میٹرک پروگرام۔';
    $plain = fn (?string $text) => $text === null ? null : trim(preg_replace('/[\x{2066}-\x{2069}]/u', '', $text));
    $image = url(trim($__env->yieldContent('image')) ?: ($logo ?: $site->heroImage()));
    $jsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            array_filter([
                '@type' => 'EducationalOrganization',
                'name' => $siteName,
                'url' => route('website.home'),
                'logo' => $logo ? url($logo) : null,
                'alternateName' => 'Madrasa Muhammadia Dar ul Quran Wah Cantt',
                'description' => $description,
                'foundingDate' => (string) config('schoolmanagement.website.founded'),
                'founder' => config('schoolmanagement.website.founder') ? ['@type' => 'Person', 'name' => config('schoolmanagement.website.founder')] : null,
                'telephone' => $phone,
                'email' => $email,
                'sameAs' => array_values($socials) ?: null,
                'areaServed' => 'Wah Cantt',
                'knowsAbout' => collect($site->programs())->pluck('title')->values()->all(),
                'address' => $campuses->map(fn ($c) => ['@type' => 'PostalAddress', 'streetAddress' => $plain($c['address']), 'addressLocality' => 'Wah Cantt', 'addressRegion' => 'Punjab', 'addressCountry' => 'PK'])->values()->all(),
                'department' => $campuses->map(fn ($c) => array_filter(['@type' => 'EducationalOrganization', 'name' => $siteName . ' — ' . $c['label'] . ' (' . $c['name'] . ')', 'telephone' => $c['phone'], 'address' => ['@type' => 'PostalAddress', 'streetAddress' => $plain($c['address']), 'addressLocality' => 'Wah Cantt', 'addressCountry' => 'PK']]))->values()->all(),
            ]),
            ['@type' => 'WebSite', 'name' => $siteName, 'url' => route('website.home'), 'inLanguage' => 'ur'],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
@endphp
<!doctype html>
<html lang="ur" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#0f5132">
    <meta name="geo.region" content="PK-PB">
    <meta name="geo.placename" content="Wah Cantt">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="ur" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:alt" content="{{ $siteName }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="ur_PK">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $image }}">
    <link rel="icon" href="{{ config('settings.site_favicon') ?: ($logo ?: asset('favicon.ico')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Noto+Nastaliq+Urdu:wght@400..700&family=Outfit:wght@400..700&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js" defer></script>
    <script type="application/ld+json">{!! $jsonLd !!}</script>
    @stack('head')
    @include('schoolmanagement::website.partials.styles')
</head>
<body>
    <a class="skip" href="#main">مواد پر جائیں</a>

    <div class="topbar">
        <div class="wrap topbar-in">
            <p class="topbar-note">
                @if ($announcement)
                    <iconify-icon icon="lucide:megaphone" aria-hidden="true"></iconify-icon> {{ $announcement }}
                @elseif ($site->admissionsOpen())
                    <iconify-icon icon="lucide:megaphone" aria-hidden="true"></iconify-icon> داخلے جاری ہیں — <a href="{{ route('website.admission') }}">آن لائن داخلہ فارم</a>
                @endif
            </p>
            <div class="topbar-links">
                @if ($phone)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="ltr"><iconify-icon icon="lucide:phone" aria-hidden="true"></iconify-icon> {{ $phone }}</a>
                @endif
                @if ($email)
                    <a href="mailto:{{ $email }}" class="ltr hide-sm"><iconify-icon icon="lucide:mail" aria-hidden="true"></iconify-icon> {{ $email }}</a>
                @endif
                @foreach ($socials as $network => $link)
                    <a href="{{ $link }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"><iconify-icon icon="mdi:{{ $network }}" aria-hidden="true"></iconify-icon></a>
                @endforeach
            </div>
        </div>
    </div>

    <header class="header" id="top">
        <div class="wrap header-in">
            <a href="{{ route('website.home') }}" class="brand" aria-label="{{ $siteName }} — صفحۂ اوّل">
                @if ($logo)
                    <img src="{{ $logo }}" alt="" class="brand-logo" width="64" height="64">
                @endif
                @if ($titleImage)
                    <img src="{{ $titleImage }}" alt="{{ $siteName }}" class="brand-title">
                @else
                    <span class="brand-name">{{ $siteName }}</span>
                @endif
            </a>
            <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="مینیو کھولیں">
                <iconify-icon icon="lucide:menu" aria-hidden="true"></iconify-icon>
            </button>
            <nav id="site-nav" class="nav" aria-label="مرکزی مینیو">
                @foreach ($nav as $route => $label)
                    <a href="{{ route($route) }}" @if (request()->routeIs($route, $route . '.*', $route === 'website.programs' ? 'website.program' : '__', $route === 'website.news' ? 'website.post' : '__')) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
                <a href="{{ route('website.admission') }}" class="btn btn-gold nav-cta">داخلہ فارم</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-green nav-account"><iconify-icon icon="lucide:layout-dashboard" aria-hidden="true"></iconify-icon> ڈیش بورڈ</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-dark nav-account" rel="nofollow"><iconify-icon icon="lucide:log-in" aria-hidden="true"></iconify-icon> لاگ اِن</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="wrap footer-grid">
            <div>
                <div class="footer-brand">
                    @if ($logo)
                        <img src="{{ $logo }}" alt="" width="56" height="56">
                    @endif
                    <strong>{{ $siteName }}</strong>
                </div>
                <p>{{ \Illuminate\Support\Str::limit($site->setting('website_about', config('settings.site_tagline')) ?? 'قرآنِ مجید کی تعلیم: حفظ، گردان اور ترجمۂ قرآن۔', 180) }}</p>
                @if ($socials)
                    <div class="footer-social">
                        @foreach ($socials as $network => $link)
                            <a href="{{ $link }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"><iconify-icon icon="mdi:{{ $network }}" aria-hidden="true"></iconify-icon></a>
                        @endforeach
                    </div>
                @endif
            </div>
            <nav aria-label="فوری روابط">
                <h2>فوری روابط</h2>
                <ul>
                    @foreach ($nav as $route => $label)
                        <li><a href="{{ route($route) }}">{{ $label }}</a></li>
                    @endforeach
                    <li><a href="{{ route('website.admission') }}">آن لائن داخلہ</a></li>
                </ul>
            </nav>
            <nav aria-label="شعبہ جات">
                <h2>شعبہ جات</h2>
                <ul>
                    @foreach ($site->programs() as $program)
                        <li><a href="{{ route('website.program', $program['slug']) }}">{{ $program['title'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div>
                <h2>رابطہ</h2>
                @foreach ($campuses as $campus)
                    <div class="footer-campus">
                        <strong>{{ $campus['label'] }} — {{ $campus['name'] }}</strong>
                        <span><bdi>{{ $campus['address'] }}</bdi></span>
                        @if ($campus['phone'])
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $campus['phone']) }}" class="ltr">{{ $campus['phone'] }}</a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        <div class="footer-bottom">
            <div class="wrap footer-bottom-in">
                <span>© {{ now()->year }} {{ $siteName }} — جملہ حقوق محفوظ ہیں</span>
                @auth
                    <a href="{{ route('admin.dashboard') }}">ڈیش بورڈ</a>
                @else
                    <a href="{{ route('login') }}" rel="nofollow">عملہ لاگ اِن</a>
                @endauth
            </div>
        </div>
    </footer>

    @if ($whatsapp)
        <a class="whatsapp" href="https://wa.me/{{ preg_replace('/\D/', '', preg_replace('/^0/', '92', $whatsapp)) }}" target="_blank" rel="noopener" aria-label="واٹس ایپ پر رابطہ کریں">
            <iconify-icon icon="mdi:whatsapp" aria-hidden="true"></iconify-icon>
        </a>
    @endif

    <script>
        (function () {
            const toggle = document.querySelector('.nav-toggle');
            const nav = document.getElementById('site-nav');
            toggle.addEventListener('click', () => {
                const open = toggle.getAttribute('aria-expanded') !== 'true';
                toggle.setAttribute('aria-expanded', String(open));
                toggle.setAttribute('aria-label', open ? 'مینیو بند کریں' : 'مینیو کھولیں');
                nav.classList.toggle('open', open);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
