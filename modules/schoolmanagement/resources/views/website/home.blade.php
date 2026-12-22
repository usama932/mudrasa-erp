@extends('schoolmanagement::website.layout')

@php
    $site = app(\Modules\SchoolManagement\Services\WebsiteService::class);
    $about = $site->setting('website_about', config('settings.site_tagline'));
    $headMessage = $site->setting('website_head_message');
@endphp

@section('description', 'حفظِ قرآن، گردان اور ترجمۂ قرآن — ' . $site->siteName() . '، واہ کینٹ۔ دو کیمپس، آن لائن داخلہ فارم۔')

@section('content')
    <section class="hero" style="background-image: url('{{ $site->heroImage() }}')">
        <div class="wrap">
            <div class="hero-in">
                <p class="hero-bismillah" lang="ar">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
                <h1>{{ $site->siteName() }}</h1>
                <p>قرآنِ مجید کی تعلیم کا مرکز، جہاں بچے حفظ، گردان اور ترجمۂ قرآن کے ذریعے اللہ کی کتاب سے جڑتے ہیں۔</p>
                <div class="hero-actions">
                    <a class="btn btn-gold" href="{{ route('website.admission') }}"><iconify-icon icon="lucide:file-pen-line" aria-hidden="true"></iconify-icon> آن لائن داخلہ</a>
                    <a class="btn btn-outline" href="{{ route('website.programs') }}">ہمارے شعبہ جات</a>
                </div>
                <ul class="hero-tags" aria-label="شعبہ جات">
                    @foreach ($programs as $program)
                        <li>{{ $program['title'] }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="programs-title">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">ہمارے شعبہ جات</span>
                <h2 id="programs-title">قرآنِ مجید کی مکمل تعلیم</h2>
                <span class="ornament" aria-hidden="true"></span>
                <p>یاد کرنا، پختہ کرنا اور سمجھنا: تینوں مرحلے ایک ہی جگہ۔</p>
            </div>
            <div class="grid grid-3">
                @foreach ($programs as $program)
                    @include('schoolmanagement::website.partials.program-card', ['program' => $program])
                @endforeach
            </div>
        </div>
    </section>

    <section class="section alt" aria-labelledby="about-title">
        <div class="wrap about-block">
            <div>
                <span class="eyebrow">تعارف</span>
                <h2 id="about-title">{{ $site->siteName() }}</h2>
                <p>{{ $about ?: 'مدرسے کا مقصد بچوں کو قرآنِ مجید درست تلفظ کے ساتھ حفظ کروانا، حفظ کو گردان کے ذریعے پختہ کرنا اور ترجمۂ قرآن کے ذریعے اس کا مفہوم سمجھانا ہے۔' }}</p>
                @if ($headMessage)
                    <blockquote class="quote">
                        <p>{{ \Illuminate\Support\Str::limit($headMessage, 260) }}</p>
                        <footer>{{ $site->setting('website_head_name') }}@if ($site->setting('website_head_title')) — {{ $site->setting('website_head_title') }}@endif</footer>
                    </blockquote>
                @endif
                <a class="btn btn-outline-dark" href="{{ route('website.about') }}">مزید جانیے</a>
            </div>
            <figure class="about-photo" style="margin: 0">
                <img src="{{ asset(config('schoolmanagement.hifz_exam.photo', 'images/hifz-exam/madrasa.jpg')) }}" alt="{{ $site->siteName() }} کی عمارت" loading="lazy">
                <figcaption>واہ کینٹ</figcaption>
            </figure>
        </div>
    </section>

    @if ($stats)
        <section class="stats" aria-label="اعداد و شمار">
            <div class="wrap stats-grid">
                @foreach ($stats as $label => $value)
                    <div class="stat"><strong>{{ number_format($value) }}</strong><span>{{ $label }}</span></div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($posts->isNotEmpty())
        <section class="section" aria-labelledby="news-title">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">خبریں اور اعلانات</span>
                    <h2 id="news-title">تازہ ترین</h2>
                    <span class="ornament" aria-hidden="true"></span>
                </div>
                <div class="grid grid-3">
                    @foreach ($posts as $post)
                        @include('schoolmanagement::website.partials.post-card', ['post' => $post])
                    @endforeach
                </div>
                <p style="text-align: center; margin-top: 28px"><a class="btn btn-outline-dark" href="{{ route('website.news') }}">تمام خبریں</a></p>
            </div>
        </section>
    @endif

    @if ($photos->isNotEmpty())
        <section class="section alt" aria-labelledby="gallery-title">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">گیلری</span>
                    <h2 id="gallery-title">مدرسے کی جھلکیاں</h2>
                    <span class="ornament" aria-hidden="true"></span>
                </div>
                @include('schoolmanagement::website.partials.gallery', ['photos' => $photos])
                <p style="text-align: center; margin-top: 28px"><a class="btn btn-outline-dark" href="{{ route('website.gallery') }}">مکمل گیلری</a></p>
            </div>
        </section>
    @endif

    <section class="section" aria-labelledby="campus-title">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">ہمارے کیمپس</span>
                <h2 id="campus-title">واہ کینٹ میں ہمارے کیمپس</h2>
                <span class="ornament" aria-hidden="true"></span>
            </div>
            <div class="grid grid-2">
                @foreach ($campuses as $campus)
                    @include('schoolmanagement::website.partials.campus-card', ['campus' => $campus])
                @endforeach
            </div>
        </div>
    </section>

    @include('schoolmanagement::website.partials.cta')
@endsection
