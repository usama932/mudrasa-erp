@extends('schoolmanagement::website.layout')

@php
    $site = app(\Modules\SchoolManagement\Services\WebsiteService::class);
    $about = $site->setting('website_about', config('settings.site_tagline'));
    $headMessage = $site->setting('website_head_message');
@endphp

@section('title', 'تعارف')
@section('description', $site->siteName() . ' کا تعارف: حفظِ قرآن، گردان اور ترجمۂ قرآن کی تعلیم، واہ کینٹ۔')

@section('content')
    @include('schoolmanagement::website.partials.page-head', ['title' => 'تعارف', 'crumbs' => ['تعارف' => null]])

    <section class="section">
        <div class="wrap about-block">
            <div>
                <span class="eyebrow">ہمارے بارے میں</span>
                <h2>{{ $site->siteName() }}</h2>
                @foreach (preg_split('/\R{2,}/u', $about ?: 'مدرسے کا مقصد بچوں کو قرآنِ مجید درست تلفظ کے ساتھ حفظ کروانا، حفظ کو گردان کے ذریعے پختہ کرنا اور ترجمۂ قرآن کے ذریعے اس کا مفہوم سمجھانا ہے۔') as $paragraph)
                    <p style="white-space: pre-line">{{ $paragraph }}</p>
                @endforeach
            </div>
            <figure class="about-photo" style="margin: 0">
                <img src="{{ asset(config('schoolmanagement.hifz_exam.photo', 'images/hifz-exam/madrasa.jpg')) }}" alt="{{ $site->siteName() }} کی عمارت">
            </figure>
        </div>
    </section>

    @if ($headMessage)
        <section class="section alt" aria-labelledby="head-title">
            <div class="wrap narrow">
                <div class="section-head">
                    <span class="eyebrow">پیغام</span>
                    <h2 id="head-title">{{ $site->setting('website_head_title', 'مہتمم صاحب') }} کا پیغام</h2>
                    <span class="ornament" aria-hidden="true"></span>
                </div>
                <blockquote class="quote">
                    <p style="white-space: pre-line">{{ $headMessage }}</p>
                    @if ($site->setting('website_head_name'))
                        <footer>{{ $site->setting('website_head_name') }}</footer>
                    @endif
                </blockquote>
            </div>
        </section>
    @endif

    <section class="section" aria-labelledby="what-title">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">ہم کیا پڑھاتے ہیں</span>
                <h2 id="what-title">تین شعبے، ایک مقصد</h2>
                <span class="ornament" aria-hidden="true"></span>
            </div>
            <div class="grid grid-3">
                @foreach ($programs as $program)
                    @include('schoolmanagement::website.partials.program-card', ['program' => $program])
                @endforeach
            </div>
        </div>
    </section>

    @include('schoolmanagement::website.partials.cta')
@endsection
