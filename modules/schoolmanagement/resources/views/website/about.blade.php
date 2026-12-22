@extends('schoolmanagement::website.layout')

@php
    $site = app(\Modules\SchoolManagement\Services\WebsiteService::class);
    $about = config('schoolmanagement.website.about');
    $custom = $site->setting('website_about');
    $headMessage = $site->setting('website_head_message');
    $campuses = $site->campuses();
@endphp

@section('title', 'تعارف — 1999ء سے قرآن کی خدمت')
@section('description', 'مدرسہ محمدیہ دارالقرآن واہ کینٹ کا تعارف: 1999ء میں قاری محمد امین صاحب کے ہاتھوں قیام، مقصد، عزم، دو کیمپس اور مدرسے کی خصوصیات۔')

@section('content')
    @include('schoolmanagement::website.partials.page-head', ['title' => 'تعارف', 'crumbs' => ['تعارف' => null]])

    <section class="section">
        <div class="wrap about-block">
            <div>
                <span class="eyebrow">1999ء سے قرآن کی خدمت</span>
                <h2>{{ $site->siteName() }}</h2>
                <p class="lead">{{ $about['intro'] }}</p>
                @if ($custom)
                    @foreach (preg_split('/\R{2,}/u', $custom) as $paragraph)
                        <p style="white-space: pre-line">{{ $paragraph }}</p>
                    @endforeach
                @endif
                <ul class="facts">
                    <li><strong>{{ config('schoolmanagement.website.founded') }}</strong><span>سالِ قیام ({{ config('schoolmanagement.website.founded_hijri') }})</span></li>
                    <li><strong>{{ $campuses->count() }}</strong><span>کیمپس</span></li>
                    @if ($campuses->sum('classes'))
                        <li><strong>{{ $campuses->sum('classes') }}</strong><span>حفظ کی جماعتیں</span></li>
                    @endif
                </ul>
            </div>
            <figure class="about-photo" style="margin: 0">
                <img src="{{ asset(config('schoolmanagement.hifz_exam.photo', 'images/hifz-exam/madrasa.jpg')) }}" alt="{{ $site->siteName() }} واہ کینٹ کی عمارت" loading="lazy" width="800" height="600">
                <figcaption>بانی: {{ config('schoolmanagement.website.founder') }}</figcaption>
            </figure>
        </div>
    </section>

    <section class="section alt" aria-labelledby="mission-title">
        <div class="wrap narrow">
            <div class="section-head">
                <span class="eyebrow">ہمارا مقصد</span>
                <h2 id="mission-title">قرآن کی حفاظت، اللہ کا وعدہ</h2>
                <span class="ornament" aria-hidden="true"></span>
            </div>
            <figure class="ayah">
                <blockquote lang="ar">{{ $about['ayah'] }}</blockquote>
                <figcaption>{{ $about['ayah_translation'] }} <cite>({{ $about['ayah_ref'] }})</cite></figcaption>
            </figure>
            <p class="lead" style="text-align: center">{{ $about['mission'] }}</p>
        </div>
    </section>

    <section class="section" aria-labelledby="resolve-title">
        <div class="wrap about-block" style="align-items: start">
            <div>
                <span class="eyebrow">ہمارا عزم</span>
                <h2 id="resolve-title">قرآن کی روشنی نسل در نسل</h2>
                <p>{{ $about['resolve'] }}</p>
                @if ($headMessage)
                    <blockquote class="quote">
                        <p style="white-space: pre-line">{{ $headMessage }}</p>
                        <footer>{{ $site->setting('website_head_name', config('schoolmanagement.website.founder')) }}@if ($site->setting('website_head_title')) — {{ $site->setting('website_head_title') }}@endif</footer>
                    </blockquote>
                @endif
            </div>
            <div class="card">
                <div class="card-body">
                    <h3>مدرسے کی خصوصیات</h3>
                    <ul class="ticks">
                        @foreach ($about['features'] as $feature)
                            <li>{{ $feature }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section alt" aria-labelledby="campus-title">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">کیمپس اور تعلیمی نظام</span>
                <h2 id="campus-title">دو کیمپس، ایک نظام</h2>
                <span class="ornament" aria-hidden="true"></span>
                <p>{{ $about['campuses_note'] }}</p>
            </div>
            <div class="grid grid-2">
                @foreach ($campuses as $campus)
                    @include('schoolmanagement::website.partials.campus-card', ['campus' => $campus])
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="what-title">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">شعبہ جات</span>
                <h2 id="what-title">ہم کیا پڑھاتے ہیں</h2>
                <span class="ornament" aria-hidden="true"></span>
            </div>
            <div class="grid grid-4">
                @foreach ($programs as $program)
                    @include('schoolmanagement::website.partials.program-card', ['program' => $program])
                @endforeach
            </div>
        </div>
    </section>

    @include('schoolmanagement::website.partials.cta')
@endsection
