{{-- Styles of the public website. Plain CSS: the site does not depend on the admin build. --}}
<style>
    :root {
        --green: #0f5132; --green-2: #198754; --green-soft: #e8f3ec;
        --gold: #c9a84c; --gold-dark: #9a7b2a; --gold-soft: #fbf6e6;
        --navy: #16324f; --ink: #1f2933; --muted: #5b6672; --line: #e3e7ea; --bg: #f7f8f5;
        --radius: 14px; --shadow: 0 10px 30px rgba(16, 40, 30, .08);
    }
    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body { margin: 0; background: #fff; color: var(--ink); font-family: "Noto Nastaliq Urdu", Outfit, serif; font-size: 16px; line-height: 2.2; }
    img { max-width: 100%; height: auto; }
    a { color: var(--green-2); }
    h1, h2, h3 { line-height: 1.9; margin: 0 0 .4em; color: var(--navy); }
    p { margin: 0 0 1em; }
    .ltr { direction: ltr; unicode-bidi: isolate; font-family: Outfit, sans-serif; }
    .wrap { width: min(1180px, 100% - 32px); margin-inline: auto; }
    :focus-visible { outline: 3px solid var(--gold); outline-offset: 3px; border-radius: 4px; }
    .skip { position: absolute; inset-inline-start: 8px; top: -60px; background: var(--navy); color: #fff; padding: 4px 14px; border-radius: 8px; z-index: 100; }
    .skip:focus { top: 8px; }
    .hide-sm { display: inline-flex; }
    .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }

    /* Buttons */
    .btn { display: inline-flex; align-items: center; gap: 8px; padding: 6px 22px; border-radius: 999px; font: inherit; font-weight: 700; line-height: 2.1; text-decoration: none; border: 2px solid transparent; cursor: pointer; transition: transform .15s, background .15s; }
    .btn:hover { transform: translateY(-1px); }
    .btn-gold { background: var(--gold); color: #1d1606; }
    .btn-gold:hover { background: #d8b95c; }
    .btn-green { background: var(--green-2); color: #fff; }
    .btn-green:hover { background: var(--green); }
    .btn-outline { border-color: currentColor; color: #fff; }
    .btn-outline-dark { border-color: var(--green-2); color: var(--green-2); }

    /* Top bar and header */
    .topbar { background: var(--green); color: #e9f3ec; font-size: 13px; }
    .topbar-in { display: flex; justify-content: space-between; align-items: center; gap: 12px; min-height: 40px; }
    .topbar-note { margin: 0; display: flex; align-items: center; gap: 6px; }
    .topbar a { color: #fff; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
    .topbar-note a { color: var(--gold); font-weight: 700; }
    .topbar-links { display: flex; align-items: center; gap: 14px; }
    .header { position: sticky; top: 0; z-index: 50; background: rgba(255, 255, 255, .97); border-bottom: 1px solid var(--line); box-shadow: 0 2px 12px rgba(0, 0, 0, .04); }
    .header-in { display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 84px; }
    .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; min-width: 0; }
    .brand-logo { width: 64px; height: 64px; object-fit: contain; flex: none; }
    .brand-title { height: 48px; width: auto; }
    .brand-name { font-size: 20px; font-weight: 700; color: var(--navy); }
    .nav { display: flex; align-items: center; gap: 2px; }
    .nav a { padding: 2px 12px; border-radius: 999px; color: var(--ink); text-decoration: none; font-size: 15px; }
    .nav a:hover, .nav a[aria-current="page"] { background: var(--green-soft); color: var(--green); }
    .nav .nav-cta { margin-inline-start: 8px; color: #1d1606; }
    .nav .nav-cta:hover { background: #d8b95c; color: #1d1606; }
    .nav .nav-account { margin-inline-start: 6px; padding: 3px 16px; border-width: 2px; font-size: 15px; }
    .nav .btn-green.nav-account, .nav .btn-green.nav-account:hover { color: #fff; background: var(--green-2); }
    .nav .btn-outline-dark.nav-account:hover { background: var(--green-soft); }
    .nav-toggle { display: none; border: 1px solid var(--line); background: #fff; border-radius: 10px; width: 44px; height: 44px; font-size: 24px; color: var(--navy); cursor: pointer; }

    /* Hero */
    .hero { position: relative; isolation: isolate; color: #fff; background: var(--navy) center / cover no-repeat; }
    .hero::before { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(270deg, rgba(10, 45, 30, .92) 0%, rgba(10, 45, 30, .72) 45%, rgba(10, 30, 50, .35) 100%); }
    .hero-in { padding: 88px 0 104px; max-width: 680px; }
    .hero-bismillah { color: var(--gold); font-size: 22px; margin: 0 0 6px; }
    .hero h1 { color: #fff; font-size: clamp(30px, 5vw, 50px); line-height: 1.8; }
    .hero p { color: #dfeae3; font-size: 18px; }
    .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 18px; }
    .hero-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 26px; padding: 0; list-style: none; }
    .hero-tags li { background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .25); border-radius: 999px; padding: 0 14px; font-size: 14px; }

    /* Sections */
    .section { padding: 72px 0; }
    .section.alt { background: var(--bg); }
    .section-head { text-align: center; max-width: 680px; margin: 0 auto 36px; }
    .eyebrow { display: block; margin-bottom: 4px; color: var(--gold-dark); font-weight: 700; font-size: 14px; line-height: 2.4; }
    .section-head h2 { font-size: clamp(24px, 3.4vw, 34px); }
    .section-head p { color: var(--muted); }
    .ornament { display: block; width: 90px; height: 10px; margin: 6px auto 14px; background: radial-gradient(circle, var(--gold) 3px, transparent 4px) center / 18px 10px repeat-x; }

    .page-head { background: linear-gradient(135deg, var(--green) 0%, var(--navy) 100%); color: #fff; padding: 48px 0 40px; }
    .page-head h1 { color: #fff; font-size: clamp(26px, 4vw, 38px); margin: 0; }
    .crumbs { display: flex; gap: 8px; padding: 0; margin: 4px 0 0; list-style: none; font-size: 14px; color: #cfe1d6; }
    .crumbs a { color: var(--gold); text-decoration: none; }
    .crumbs li + li::before { content: "‹"; margin-inline-end: 8px; color: #9fbfae; }

    .grid { display: grid; gap: 24px; }
    .grid-3 { grid-template-columns: repeat(3, 1fr); }
    .grid-2 { grid-template-columns: repeat(2, 1fr); }
    .grid-4 { grid-template-columns: repeat(4, 1fr); }

    .card { background: #fff; border: 1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; display: flex; flex-direction: column; }
    .card-body { padding: 22px 24px 24px; display: flex; flex-direction: column; flex: 1; }
    .card h3 { font-size: 22px; }
    .card p { color: var(--muted); }
    .card .more { margin-top: auto; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }

    .program-icon { width: 64px; height: 64px; border-radius: 18px; display: grid; place-items: center; font-size: 32px; background: var(--green-soft); color: var(--green-2); margin-bottom: 10px; }
    .program-card { border-top: 4px solid var(--gold); }
    .ticks { list-style: none; padding: 0; margin: 0 0 16px; }
    .ticks li { position: relative; padding-inline-start: 26px; }
    .ticks li::before { content: ""; position: absolute; inset-inline-start: 0; top: 16px; width: 14px; height: 14px; border-radius: 50%; background: var(--green-2); box-shadow: inset 0 0 0 3px #d4ecdd; }

    .about-block { display: grid; grid-template-columns: 1.1fr 1fr; gap: 40px; align-items: center; }
    .about-photo { position: relative; border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); }
    .about-photo img { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; }
    .about-photo figcaption { position: absolute; bottom: 12px; inset-inline-start: 12px; background: var(--gold); color: #1d1606; border-radius: 999px; padding: 0 14px; font-weight: 700; font-size: 14px; }
    .quote { border-inline-start: 4px solid var(--gold); background: var(--gold-soft); padding: 14px 20px; border-radius: 0 var(--radius) var(--radius) 0; }
    .quote footer { color: var(--gold-dark); font-weight: 700; }

    .stats { background: linear-gradient(135deg, var(--navy), var(--green)); color: #fff; }
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 20px; text-align: center; padding: 44px 0; }
    .stat strong { display: block; font-family: Outfit, sans-serif; font-size: 42px; line-height: 1.3; color: var(--gold); }
    .stat span { color: #dce9e1; }

    .post-card img, .post-card .post-placeholder { width: 100%; aspect-ratio: 16 / 9; object-fit: cover; display: block; }
    .post-placeholder { display: grid; place-items: center; background: var(--green-soft); color: var(--green-2); font-size: 42px; }
    .post-date { color: var(--gold-dark); font-size: 14px; }
    .post-body { white-space: pre-line; }

    .gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px; }
    .gallery a { position: relative; display: block; border-radius: 12px; overflow: hidden; aspect-ratio: 1; background: var(--bg); }
    .gallery img { width: 100%; height: 100%; object-fit: cover; transition: transform .3s; }
    .gallery a:hover img { transform: scale(1.05); }
    .gallery span { position: absolute; inset: auto 0 0; padding: 4px 10px; background: linear-gradient(transparent, rgba(0, 0, 0, .7)); color: #fff; font-size: 13px; }

    .campus-card .card-body { gap: 4px; }
    .campus-tag { align-self: flex-start; background: var(--gold-soft); color: var(--gold-dark); border-radius: 999px; padding: 0 12px; font-size: 13px; font-weight: 700; }
    .contact-line { display: flex; align-items: flex-start; gap: 10px; color: var(--ink); text-decoration: none; }
    .contact-line iconify-icon { color: var(--green-2); margin-top: 10px; flex: none; }

    .cta { background: var(--gold-soft); border-block: 1px solid #efe3bd; }
    .cta-in { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 40px 0; }
    .cta h2 { margin: 0; }

    .empty { text-align: center; color: var(--muted); padding: 40px 0; }
    .narrow { max-width: 820px; margin-inline: auto; }

    /* Forms */
    .form-card { background: #fff; border: 1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow); padding: 28px; }
    .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px 20px; }
    .form-grid .full { grid-column: 1 / -1; }
    .field label { display: block; font-weight: 700; font-size: 15px; color: var(--navy); }
    .field .req { color: #b42318; }
    .field input, .field select, .field textarea { width: 100%; font: inherit; font-size: 15px; line-height: 2; padding: 4px 12px; border: 1px solid #cfd6dc; border-radius: 10px; background: #fff; color: var(--ink); }
    .field input:focus, .field select:focus, .field textarea:focus { outline: 3px solid rgba(201, 168, 76, .35); border-color: var(--gold); }
    .field .hint { color: var(--muted); font-size: 13px; }
    .field .error { color: #b42318; font-size: 13px; }
    .alert { border-radius: var(--radius); padding: 14px 18px; margin-bottom: 20px; }
    .alert-success { background: #ecfdf3; border: 1px solid #abefc6; color: #05603a; }
    .alert-error { background: #fef3f2; border: 1px solid #fecdca; color: #b42318; }
    .alert ul { margin: 0; padding-inline-start: 20px; }
    .hp { position: absolute; inset-inline-start: -9999px; width: 1px; height: 1px; overflow: hidden; }

    /* Content blocks */
    .lead { font-size: 18px; color: var(--ink); }
    .sub-title { font-size: 21px; margin-top: 22px; padding-inline-start: 12px; border-inline-start: 4px solid var(--gold); }
    .card-title { font-size: 21px; }
    .side-stack { display: flex; flex-direction: column; gap: 20px; position: sticky; top: 104px; }
    .side-stack .more { display: inline-flex; }
    .table-wrap { overflow-x: auto; border: 1px solid var(--line); border-radius: var(--radius); background: #fff; box-shadow: var(--shadow); }
    .table { width: 100%; border-collapse: collapse; min-width: 560px; }
    .table th, .table td { padding: 6px 14px; border-bottom: 1px solid var(--line); text-align: center; }
    .table thead th { background: var(--green); color: #fff; font-weight: 700; }
    .table tbody th { text-align: start; color: var(--navy); background: var(--bg); white-space: nowrap; }
    .table tr.total td, .table tr.total th { background: var(--gold-soft); font-weight: 700; color: var(--gold-dark); }
    .table td { font-family: Outfit, "Noto Nastaliq Urdu", serif; }
    .plan-card { border-top: 4px solid var(--green-2); }
    .steps { list-style: none; counter-reset: step; padding: 0; margin: 0; }
    .steps li { counter-increment: step; position: relative; padding-inline-start: 34px; line-height: 2.3; }
    .steps li::before { content: counter(step); position: absolute; inset-inline-start: 0; top: 9px; width: 24px; height: 24px; border-radius: 50%; background: var(--green-soft); color: var(--green); font: 700 13px/24px Outfit, sans-serif; text-align: center; }
    .steps li:last-child { color: var(--green); font-weight: 700; }
    .note { display: flex; gap: 8px; margin-top: 20px; padding: 10px 16px; border-radius: var(--radius); background: var(--gold-soft); color: #6b5317; }
    .note iconify-icon { margin-top: 10px; flex: none; }
    .facts { display: flex; flex-wrap: wrap; gap: 14px; list-style: none; padding: 0; margin: 8px 0 0; }
    .facts li { background: var(--green-soft); border-radius: 12px; padding: 4px 18px; text-align: center; }
    .facts strong { display: block; font: 700 26px/1.5 Outfit, sans-serif; color: var(--green); }
    .facts span { font-size: 13px; color: var(--muted); }
    .ayah { margin: 0 0 18px; text-align: center; background: #fff; border: 1px solid #efe3bd; border-radius: var(--radius); padding: 18px 20px; box-shadow: var(--shadow); }
    .ayah blockquote { margin: 0; font-family: "Amiri", "Noto Naskh Arabic", serif; font-size: 28px; line-height: 2; color: var(--green); }
    .ayah figcaption { color: var(--muted); }
    .ayah-sm { padding: 10px 14px; box-shadow: none; background: var(--gold-soft); }
    .ayah-sm blockquote { font-size: 22px; }
    .toc { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 18px; }
    .toc a { border: 1px solid var(--line); border-radius: 999px; padding: 0 14px; text-decoration: none; color: var(--green); background: #fff; font-size: 14px; }
    .toc a:hover { background: var(--green-soft); }
    [id^="rule-"], #holidays, #uniform { scroll-margin-top: 110px; }
    .feature-band { background: linear-gradient(120deg, var(--navy), var(--green)); color: #fff; }
    .feature-in { display: grid; grid-template-columns: 1fr auto; gap: 40px; align-items: center; padding: 56px 0; }
    .feature-band h2 { color: #fff; font-size: clamp(24px, 3.4vw, 34px); }
    .feature-band p { color: #dce9e1; font-size: 17px; }
    .badge-new { display: inline-block; background: var(--gold); color: #1d1606; border-radius: 999px; padding: 0 14px; font-size: 13px; font-weight: 700; }
    .ticks-light { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 20px; }
    .ticks-light li { color: #fff; }
    .ticks-light li::before { background: var(--gold); box-shadow: inset 0 0 0 3px #f3e6bd; }
    .feature-years { width: 200px; height: 200px; border-radius: 50%; border: 3px solid var(--gold); display: flex; flex-direction: column; align-items: center; justify-content: center; background: rgba(255, 255, 255, .06); }
    .feature-years strong { font: 700 72px/1 Outfit, sans-serif; color: var(--gold); }
    .feature-years span { font-size: 20px; }
    .feature-years em { font-style: normal; color: #cfe1d6; font-size: 14px; }

    /* Footer */
    .footer { background: #0c2a1d; color: #c8d8ce; font-size: 15px; }
    .footer-grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr 1.4fr; gap: 32px; padding: 56px 0 36px; }
    .footer h2 { color: #fff; font-size: 18px; position: relative; padding-bottom: 6px; margin-bottom: 12px; }
    .footer h2::after { content: ""; position: absolute; bottom: 0; inset-inline-start: 0; width: 40px; height: 3px; background: var(--gold); border-radius: 2px; }
    .footer ul { list-style: none; padding: 0; margin: 0; }
    .footer a { color: #c8d8ce; text-decoration: none; }
    .footer a:hover { color: var(--gold); }
    .footer-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
    .footer-brand img { background: #fff; border-radius: 50%; padding: 3px; }
    .footer-brand strong { color: #fff; font-size: 18px; }
    .footer-social { display: flex; gap: 10px; font-size: 22px; }
    .footer-campus { display: flex; flex-direction: column; margin-bottom: 12px; line-height: 2; }
    .footer-campus strong { color: #fff; font-weight: 600; }
    .footer-bottom { border-top: 1px solid rgba(255, 255, 255, .08); font-size: 13px; }
    .footer-bottom-in { display: flex; justify-content: space-between; gap: 12px; padding: 12px 0; }

    .whatsapp { position: fixed; bottom: 20px; inset-inline-start: 20px; z-index: 60; width: 56px; height: 56px; border-radius: 50%; background: #25d366; color: #fff; display: grid; place-items: center; font-size: 30px; box-shadow: 0 8px 20px rgba(0, 0, 0, .2); }

    .pagination { display: flex; justify-content: center; gap: 6px; margin-top: 30px; flex-wrap: wrap; }
    .pagination a, .pagination span { min-width: 40px; text-align: center; padding: 0 10px; border: 1px solid var(--line); border-radius: 8px; text-decoration: none; }
    .pagination .current { background: var(--green-2); color: #fff; border-color: var(--green-2); }

    @media (max-width: 980px) {
        .grid-3, .grid-4 { grid-template-columns: repeat(2, 1fr); }
        .footer-grid { grid-template-columns: 1fr 1fr; }
        .about-block { grid-template-columns: 1fr; }
        .side-stack { position: static; }
        .feature-in { grid-template-columns: 1fr; }
        .feature-years { display: none; }
        .nav-toggle { display: grid; place-items: center; }
        .nav { display: none; position: absolute; inset: 100% 0 auto; flex-direction: column; align-items: stretch; background: #fff; border-bottom: 1px solid var(--line); padding: 10px 16px 16px; box-shadow: var(--shadow); }
        .nav.open { display: flex; }
        .nav a { padding: 4px 12px; }
        .nav .nav-cta { margin: 8px 0 0; justify-content: center; }
        .nav .nav-account { margin: 6px 0 0; justify-content: center; }
        .header-in { position: relative; }
    }
    @media (max-width: 640px) {
        .grid-3, .grid-2, .grid-4, .form-grid, .footer-grid { grid-template-columns: 1fr; }
        .hide-sm { display: none; }
        .ticks-light { grid-template-columns: 1fr; }
        .ayah blockquote { font-size: 22px; }
        .brand-title { height: 36px; }
        .brand-logo { width: 48px; height: 48px; }
        .topbar-in { flex-direction: column; align-items: flex-start; padding: 4px 0; gap: 0; }
        .hero-in { padding: 60px 0 72px; }
        .section { padding: 52px 0; }
        .cta-in { flex-direction: column; text-align: center; }
        .footer-bottom-in { flex-direction: column; align-items: center; }
    }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { transition: none !important; scroll-behavior: auto !important; }
    }
</style>
