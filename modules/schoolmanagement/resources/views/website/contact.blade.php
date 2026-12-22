@extends('schoolmanagement::website.layout')

@php
    $site = app(\Modules\SchoolManagement\Services\WebsiteService::class);
    $whatsapp = $site->setting('website_whatsapp');
    $email = $site->setting('website_email');
    $hours = $site->setting('website_office_hours');
@endphp

@section('title', 'رابطہ')
@section('description', $site->siteName() . ' سے رابطہ: فون، واٹس ایپ، ای میل اور کیمپس کے پتے۔')

@section('content')
    @include('schoolmanagement::website.partials.page-head', ['title' => 'رابطہ', 'crumbs' => ['رابطہ' => null]])

    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <h2>ہم سے رابطہ کریں</h2>
                <span class="ornament" aria-hidden="true"></span>
                <p>داخلے، اوقات یا کسی بھی معلومات کے لیے قریبی کیمپس پر فون کریں یا تشریف لائیں۔</p>
            </div>

            @if ($whatsapp || $email || $hours)
                <div class="grid grid-3" style="margin-bottom: 28px">
                    @if ($whatsapp)
                        <a class="card" style="text-decoration: none" href="https://wa.me/{{ preg_replace('/\D/', '', preg_replace('/^0/', '92', $whatsapp)) }}" target="_blank" rel="noopener">
                            <div class="card-body"><span class="program-icon"><iconify-icon icon="mdi:whatsapp" aria-hidden="true"></iconify-icon></span><h3>واٹس ایپ</h3><span class="ltr">{{ $whatsapp }}</span></div>
                        </a>
                    @endif
                    @if ($email)
                        <a class="card" style="text-decoration: none" href="mailto:{{ $email }}">
                            <div class="card-body"><span class="program-icon"><iconify-icon icon="lucide:mail" aria-hidden="true"></iconify-icon></span><h3>ای میل</h3><span class="ltr">{{ $email }}</span></div>
                        </a>
                    @endif
                    @if ($hours)
                        <div class="card">
                            <div class="card-body"><span class="program-icon"><iconify-icon icon="lucide:clock" aria-hidden="true"></iconify-icon></span><h3>دفتری اوقات</h3><p style="white-space: pre-line">{{ $hours }}</p></div>
                        </div>
                    @endif
                </div>
            @endif

            <div class="grid grid-2">
                @foreach ($campuses as $campus)
                    @include('schoolmanagement::website.partials.campus-card', ['campus' => $campus])
                @endforeach
            </div>
        </div>
    </section>

    @include('schoolmanagement::website.partials.cta')
@endsection
