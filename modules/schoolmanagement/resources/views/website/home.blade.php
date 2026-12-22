@extends('schoolmanagement::website.layout')

@php
    $site = app(\Modules\SchoolManagement\Services\WebsiteService::class);
    $about = config('schoolmanagement.website.about.intro');
    $headMessage = $site->setting('website_head_message');
@endphp

@section('title', 'حفظِ قرآن، ترجمہ اور 6 سالہ حفظ و میٹرک — واہ کینٹ')
@section('description', $site->siteName() . ' واہ کینٹ: 1999ء سے حفظِ قرآن، گردان، ترجمۃ القرآن اور 6 سالہ حفظ و میٹرک پروگرام۔ دو کیمپس، 2 سے 4 سالہ حفظ نصاب، آن لائن داخلہ فارم۔')

@push('head')
    <link rel="preload" as="image" href="{{ $site->heroImage() }}">
@endpush

@section('content')
    <section class="hero" style="background-image: url('{{ $site->heroImage() }}')">
        <div class="wrap">
            <div class="hero-in">
                <p class="hero-bismillah" lang="ar">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
                <h1>{{ $site->siteName() }}</h1>
                <p>1999ء سے واہ کینٹ میں قرآنِ مجید کی خدمت: حفظ، گردان اور ترجمۃ القرآن کے ساتھ اب 6 سالہ حفظ و میٹرک پروگرام بھی۔</p>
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
                <p>یاد کرنا، پختہ کرنا، سمجھنا اور ساتھ میں عصری تعلیم: سب ایک ہی جگہ۔</p>
            </div>
            <div class="grid grid-4">
                @foreach ($programs as $program)
                    @include('schoolmanagement::website.partials.program-card', ['program' => $program])
                @endforeach
            </div>
        </div>
    </section>

    @isset($programs['hifz-matric'])
        @php $combo = $programs['hifz-matric']; @endphp
        <section class="feature-band" aria-labelledby="combo-title">
            <div class="wrap feature-in">
                <div>
                    <span class="badge-new">نیا پروگرام</span>
                    <h2 id="combo-title">{{ $combo['title'] }}</h2>
                    <p>{{ $combo['summary'] }}</p>
                    <ul class="ticks ticks-light">
                        @foreach ($combo['points'] as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                    <div class="hero-actions">
                        <a class="btn btn-gold" href="{{ route('website.program', 'hifz-matric') }}">مقاصد اور فوائد</a>
                        <a class="btn btn-outline" href="{{ route('website.admission', ['program' => 'hifz-matric']) }}">داخلہ فارم</a>
                    </div>
                </div>
                <div class="feature-years" aria-hidden="true"><strong>6</strong><span>سال</span><em>حفظ + میٹرک</em></div>
            </div>
        </section>
    @endisset

    <section class="section alt" aria-labelledby="about-title">
        <div class="wrap about-block">
            <div>
                <span class="eyebrow">تعارف</span>
                <h2 id="about-title">{{ $site->siteName() }}</h2>
                <p style="color: var(--gold-dark)">بانی: {{ config('schoolmanagement.website.founder') }} — {{ config('schoolmanagement.website.founded') }}ء</p>
                <p>{{ $about }}</p>
                <figure class="ayah ayah-sm">
                    <blockquote lang="ar">{{ config('schoolmanagement.website.about.ayah') }}</blockquote>
                    <figcaption>{{ config('schoolmanagement.website.about.ayah_translation') }}</figcaption>
                </figure>
                @if ($headMessage)
                    <blockquote class="quote">
                        <p>{{ \Illuminate\Support\Str::limit($headMessage, 260) }}</p>
                        <footer>{{ $site->setting('website_head_name', config('schoolmanagement.website.founder')) }}@if ($site->setting('website_head_title')) — {{ $site->setting('website_head_title') }}@endif</footer>
                    </blockquote>
                @endif
                <a class="btn btn-outline-dark" href="{{ route('website.about') }}">مزید جانیے</a>
            </div>
            <figure class="about-photo" style="margin: 0">
                <img src="{{ asset(config('schoolmanagement.hifz_exam.photo', 'images/hifz-exam/madrasa.jpg')) }}" alt="{{ $site->siteName() }} واہ کینٹ کی عمارت" loading="lazy" width="800" height="600">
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
