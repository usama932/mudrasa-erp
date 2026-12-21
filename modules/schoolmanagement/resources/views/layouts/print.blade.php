@php
    // Letterhead: site logo, the calligraphic name from config/receipt.php (or the site name), campus and date.
    $siteName = config('settings.app_name') ?: config('receipt.title_text') ?: config('app.name');
    $logo = config('settings.site_icon') ?: config('settings.site_logo_lite');
    $titleImage = config('receipt.title_image');
    $titleImage = $titleImage && file_exists(public_path($titleImage)) ? asset($titleImage) : null;
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ \App\Services\LanguageService::isRtl() ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400..700&family=Outfit:wght@400..700&display=swap" rel="stylesheet">
    <style>
        :root { --ink: #111827; --muted: #6b7280; --line: #d1d5db; --soft: #f3f4f6; --brand: #047857; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #e5e7eb; color: var(--ink); font-family: Outfit, "Noto Nastaliq Urdu", serif; font-size: 13px; line-height: 1.9; }
        .sheet { background: #fff; width: 210mm; min-height: 297mm; margin: 12px auto; padding: 12mm; }
        .sheet.landscape { width: 297mm; min-height: 210mm; }
        .head { display: flex; align-items: center; gap: 12px; border-bottom: 2px solid var(--brand); padding-bottom: 6px; margin-bottom: 10px; }
        .head-logo { width: 20mm; height: 20mm; object-fit: contain; flex: none; }
        .head-name { flex: 1; min-width: 0; text-align: center; }
        .head-name img { display: block; max-width: 100%; max-height: 17mm; margin: 0 auto; }
        .head h1 { margin: 0; font-size: 20px; color: var(--brand); line-height: 1.8; }
        .head .sub { color: var(--muted); font-size: 12px; }
        .head-date { flex: none; min-width: 20mm; text-align: end; }
        .doc-title { text-align: center; font-size: 16px; font-weight: 700; margin: 4px 0 10px; }
        .meta { display: grid; grid-template-columns: repeat(2, 1fr); gap: 2px 16px; margin-bottom: 10px; }
        .meta div { display: flex; gap: 6px; }
        .meta b { color: var(--muted); font-weight: 400; min-width: 90px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid var(--line); padding: 2px 6px; text-align: start; vertical-align: middle; }
        th { background: var(--soft); font-weight: 600; }
        td.num, th.num { text-align: center; font-variant-numeric: tabular-nums; }
        .tiny th, .tiny td { padding: 1px 2px; font-size: 11px; text-align: center; }
        .totals td { font-weight: 700; background: var(--soft); }
        .sign { display: flex; justify-content: space-between; margin-top: 36px; }
        .sign span { border-top: 1px solid var(--ink); padding-top: 2px; min-width: 140px; text-align: center; }
        .badge-pass { color: #047857; font-weight: 700; }
        .badge-fail { color: #b91c1c; font-weight: 700; }
        .toolbar { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 8px; margin: 12px; }
        .toolbar form { display: contents; }
        .toolbar button, .toolbar a { font: inherit; line-height: 1.9; padding: 3px 16px; border: 1px solid var(--line); border-radius: 6px; background: #fff; color: var(--ink); text-decoration: none; cursor: pointer; }
        .toolbar .primary { background: var(--brand); border-color: var(--brand); color: #fff; }
        .toolbar .danger { background: #b91c1c; border-color: #b91c1c; color: #fff; }
        .toolbar :focus-visible { outline: 2px solid var(--ink); outline-offset: 2px; }
        .ltr { direction: ltr; unicode-bidi: embed; }
        @media print {
            body { background: #fff; }
            .sheet { margin: 0; width: auto; min-height: auto; padding: 8mm; box-shadow: none; }
            .toolbar, .no-print { display: none !important; }
            @page { size: A4 @yield('orientation', 'portrait'); margin: 6mm; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" class="primary" onclick="window.print()">{{ bi('Print') }}</button>
        @yield('toolbar_extra')
    </div>

    <main class="sheet @yield('sheet_class')">
        <header class="head">
            @if ($logo)
                <img class="head-logo" src="{{ $logo }}" alt="">
            @endif
            <div class="head-name">
                @if ($titleImage)
                    <img src="{{ $titleImage }}" alt="{{ $siteName }}">
                @else
                    <h1>{{ $siteName }}</h1>
                @endif
                @if (trim($__env->yieldContent('campus')) !== '')
                    <div class="sub">@yield('campus')</div>
                @endif
            </div>
            <div class="sub ltr head-date">{{ now()->format('d/m/Y') }}</div>
        </header>

        @yield('content')
    </main>
</body>
</html>
