{{--
    Stand-alone print page for receipt slips (no admin layout around it).
    Slots: $toolbar (extra buttons), default (one or more <x-receipt.slip>).
    Size: ?size=a4 (sheet printer) or ?size=thermal (80mm receipt printer), default config('receipt.default_size').
--}}
@props(['title', 'autoPrint' => false])
@php
    $sizes = ['a4' => 'A4', 'thermal' => 'رسید پرنٹر (80mm)'];
    $size = request()->string('size')->value();
    $size = isset($sizes[$size]) ? $size : (isset($sizes[config('receipt.default_size')]) ? config('receipt.default_size') : 'a4');
@endphp
<!doctype html>
<html lang="ur" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@700&family=Michroma&family=Noto+Kufi+Arabic:wght@700&family=Noto+Nastaliq+Urdu:wght@400..700&family=Outfit:wght@400..700&display=swap" rel="stylesheet">
    <style>
        :root { --paper: {{ config('receipt.paper') }}; --ink: {{ config('receipt.ink') }}; --pen: #1b4fa8; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #d9dbe0; color: var(--ink); font-family: Outfit, "Noto Nastaliq Urdu", serif; }
        .ltr { direction: ltr; unicode-bidi: isolate; }

        .toolbar { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; padding: 12px; }
        .toolbar a, .toolbar button { font: inherit; line-height: 1.9; padding: 2px 16px; border-radius: 6px; border: 1px solid #c3c7d0; background: #fff; color: #111827; text-decoration: none; cursor: pointer; }
        .toolbar .primary { background: var(--ink); border-color: var(--ink); color: #fff; }
        .toolbar .current { outline: 2px solid var(--ink); font-weight: 700; }
        .toolbar .danger { background: #b91c1c; border-color: #b91c1c; color: #fff; }
        .toolbar :focus-visible { outline: 2px solid var(--ink); outline-offset: 2px; }
        .notice { text-align: center; color: #047857; font-weight: 700; margin: 0 0 8px; }

        .slips { display: flex; flex-direction: column; align-items: center; gap: 6mm; padding: 0 8px 24px; }
        .slip { position: relative; width: 186mm; max-width: 100%; background: var(--paper); padding: 5mm 5mm 6.5mm; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .slip-frame { position: relative; border: 0.35mm solid var(--ink); padding: 4mm 6mm 2.5mm; }

        .slip-head { display: flex; align-items: center; justify-content: space-between; gap: 5mm; }
        .slip-title { flex: 1; min-width: 0; text-align: center; }
        .slip-title img { display: block; width: 100%; max-height: 29mm; object-fit: contain; }
        .slip-title strong { font-family: Amiri, "Noto Nastaliq Urdu", serif; font-size: 12mm; line-height: 1.5; }
        /* The logo is printed in the same navy ink: grey it, then tint dark areas navy. */
        .slip-logo { position: relative; isolation: isolate; flex: none; width: 25mm; height: 25mm; border-radius: 50%; overflow: hidden; background: #fff; mix-blend-mode: multiply; }
        .slip-logo img { width: 100%; height: 100%; object-fit: contain; filter: grayscale(1) contrast(1.35); }
        .slip-logo::after { content: ""; position: absolute; inset: 0; background: var(--ink); mix-blend-mode: lighten; }

        .slip-row { display: flex; align-items: flex-end; gap: 3mm; margin-top: 2.6mm; }
        .slip-field { display: flex; align-items: flex-end; flex: 1; gap: 1.5mm; min-width: 0; }
        .slip-field.sign { flex: 1.9; }
        .slip-label { flex: none; font-size: 4mm; line-height: 1.9; }
        .slip-value { flex: 1; min-width: 0; min-height: 8mm; border-bottom: 0.35mm solid var(--ink); text-align: center; color: var(--pen); font-size: 4.4mm; font-weight: 600; line-height: 1.8; }
        .slip-value.small { font-size: 3.7mm; }
        .slip-value.number { color: #1c1c1c; font-size: 5.4mm; letter-spacing: 0.6mm; line-height: 1.4; }
        .slip-value.amount { font-size: 7mm; font-weight: 700; line-height: 1.25; }
        .slip-note { font-size: 3.1mm; font-weight: 500; }

        .slip-meals { flex: none; text-align: center; }
        .slip-meals > span { display: block; font-size: 3.8mm; line-height: 1.8; }
        .slip-meals ul { display: flex; gap: 0.8mm; margin: 0; padding: 0; list-style: none; }
        .slip-meals li { border: 0.3mm solid var(--ink); min-width: 12mm; padding: 0.6mm 1.5mm 0; font-size: 3.3mm; line-height: 2.2; }

        .slip-foot { display: grid; grid-template-columns: 1fr 1.25fr; margin-top: 3mm; }
        .slip-branch { padding: 0 3mm; text-align: center; }
        .slip-branch + .slip-branch { border-inline-start: 0.4mm solid var(--ink); }
        .slip-branch-label { display: flex; align-items: center; gap: 2mm; font-family: "Noto Kufi Arabic", sans-serif; font-size: 2.9mm; font-weight: 700; }
        .slip-branch-label::after { content: ""; flex: 1; border-top: 0.25mm solid var(--ink); }
        .slip-branch-name { font-family: Amiri, serif; font-size: 4.9mm; font-weight: 700; line-height: 1.35; }
        .slip-branch-address { font-family: Amiri, serif; font-size: 3.4mm; font-weight: 700; line-height: 1.35; }
        .slip-branch-phone { font-family: Michroma, Outfit, sans-serif; font-size: 3.7mm; font-weight: 700; line-height: 1.5; }

        .slip-tag { position: absolute; bottom: 0.6mm; inset-inline: 6mm; display: flex; justify-content: space-between; font-size: 2.5mm; line-height: 1.6; opacity: 0.8; }
        .slip-stamp { position: absolute; top: 64%; left: 21%; transform: translate(-50%, -50%) rotate(-12deg); border: 0.8mm solid #b91c1c; border-radius: 2mm; color: #b91c1c; opacity: 0.85; padding: 0 6mm; font-size: 8mm; font-weight: 700; line-height: 1.9; text-align: center; }
        .slip-stamp small { display: block; font-size: 3.2mm; }

        @media (max-width: 720px) {
            .slip-row, .slip-foot { display: flex; flex-wrap: wrap; }
            .slip-field { flex-basis: 100%; }
            .slip-logo { width: 18mm; height: 18mm; }
        }
        /* 80mm receipt printer: 72mm printable, black only, one copy per cut. */
        body.thermal { --paper: #fff; --ink: #000; --pen: #000; }
        .thermal .slips { gap: 4mm; }
        .thermal .slip { width: 80mm; padding: 2mm 4mm 5mm; print-color-adjust: economy; -webkit-print-color-adjust: economy; }
        .thermal .slip-frame { border-width: 0.3mm; padding: 2mm 2mm 1.5mm; }
        .thermal .slip-head { flex-direction: column; gap: 1mm; }
        /* Thermal prints only black dots: a larger logo, darkened so its light parts do not fade. */
        .thermal .slip-logo { width: 24mm; height: 24mm; mix-blend-mode: normal; }
        .thermal .slip-logo::after { content: none; }
        .thermal .slip-logo img { filter: grayscale(1) brightness(0.8) contrast(1.9); }
        .thermal .slip-title img { max-height: 16mm; filter: grayscale(1) contrast(1.6); }
        .thermal .slip-title strong { font-size: 7mm; }
        .thermal .slip-row { flex-wrap: wrap; gap: 0 2mm; margin-top: 1.2mm; }
        .thermal .slip-field { flex-basis: 100%; }
        .thermal .slip-label { font-size: 3.3mm; }
        .thermal .slip-value { min-height: 6.5mm; font-size: 3.8mm; font-weight: 700; }
        .thermal .slip-value.small { font-size: 3.3mm; }
        .thermal .slip-value.number { color: #000; font-size: 4.4mm; letter-spacing: 0.3mm; }
        .thermal .slip-value.amount { font-size: 6.5mm; }
        .thermal .slip-meals { flex-basis: 100%; display: flex; align-items: center; gap: 2mm; margin-top: 1mm; }
        .thermal .slip-meals li { min-width: 9mm; font-size: 3mm; line-height: 1.9; }
        .thermal .slip-foot { grid-template-columns: 1fr; gap: 1mm; margin-top: 2mm; }
        .thermal .slip-branch + .slip-branch { border-inline-start: 0; border-top: 0.3mm solid var(--ink); padding-top: 1mm; }
        .thermal .slip-branch-name { font-size: 3.8mm; }
        .thermal .slip-branch-address { font-size: 2.9mm; }
        .thermal .slip-branch-phone { font-size: 3mm; }
        .thermal .slip-tag { inset-inline: 4mm; bottom: 0.5mm; font-size: 2.4mm; opacity: 1; }
        .thermal .slip-stamp { left: 50%; top: 50%; border-color: #000; color: #000; opacity: 1; background: #fff; padding: 0 3mm; font-size: 6mm; }

        @media print {
            @page { size: A4 portrait; margin: 8mm; }
            /* Each copy is its own page: the printer cuts after it. The height is set by the script below. */
            .thermal .slips { display: block; }
            .thermal .slip { break-after: page; }
            .thermal .slip:last-child { break-after: auto; }
            body { background: none; }
            .toolbar, .notice { display: none; }
            .slips { padding: 0; }
            .slip { break-inside: avoid; }
        }
    </style>
</head>
<body class="{{ $size }}">
    <div class="toolbar">
        <button type="button" class="primary" onclick="window.print()">پرنٹ</button>
        @foreach ($sizes as $key => $label)
            <a href="{{ request()->fullUrlWithQuery(['size' => $key]) }}" @class(['current' => $key === $size]) @if ($key === $size) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
        {{ $toolbar ?? '' }}
    </div>

    @if (session('success'))
        <p class="notice" role="status">{{ session('success') }}</p>
    @endif

    <main class="slips">
        {{ $slot }}
    </main>

    @if ($size === 'thermal')
        {{-- The roll has no fixed length: make every page exactly as long as one copy. --}}
        <style id="thermal-page">@media print { @page { size: 80mm 200mm; margin: 0; } }</style>
        <script>
            (function () {
                const fit = () => {
                    const px = Math.max(...[...document.querySelectorAll('.slip')].map(s => s.getBoundingClientRect().height), 1);
                    const mm = Math.ceil(px * 25.4 / 96) + 2;
                    document.getElementById('thermal-page').textContent = '@media print { @page { size: 80mm ' + mm + 'mm; margin: 0; } }';
                };
                window.addEventListener('beforeprint', fit);
                window.addEventListener('load', () => (document.fonts?.ready ?? Promise.resolve()).then(fit));
            })();
        </script>
    @endif

    @if ($autoPrint)
        {{-- Wait for the Urdu fonts, otherwise the first print uses a fallback face. --}}
        <script>window.addEventListener('load', () => (document.fonts?.ready ?? Promise.resolve()).then(() => setTimeout(() => window.print(), 200)));</script>
    @endif
</body>
</html>
