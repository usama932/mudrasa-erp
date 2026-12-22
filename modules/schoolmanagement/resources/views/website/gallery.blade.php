@extends('schoolmanagement::website.layout')

@section('title', 'گیلری')
@section('description', 'مدرسے کی تصاویر: کلاسیں، تقاریب اور سرگرمیاں۔')

@section('content')
    @include('schoolmanagement::website.partials.page-head', ['title' => 'گیلری', 'crumbs' => ['گیلری' => null]])

    <section class="section">
        <div class="wrap">
            @if ($photos->isEmpty())
                <p class="empty">تصاویر جلد شامل کی جائیں گی۔</p>
            @else
                @include('schoolmanagement::website.partials.gallery', ['photos' => $photos])
            @endif
        </div>
    </section>
@endsection
