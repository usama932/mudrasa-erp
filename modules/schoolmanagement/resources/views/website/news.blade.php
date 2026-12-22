@extends('schoolmanagement::website.layout')

@section('title', 'خبریں اور اعلانات')
@section('description', 'مدرسے کی تازہ خبریں، امتحانات، تعطیلات اور داخلوں کے اعلانات۔')

@section('content')
    @include('schoolmanagement::website.partials.page-head', ['title' => 'خبریں اور اعلانات', 'crumbs' => ['خبریں' => null]])

    <section class="section">
        <div class="wrap">
            @if ($posts->isEmpty())
                <p class="empty">ابھی کوئی اعلان نہیں۔</p>
            @else
                <div class="grid grid-3">
                    @foreach ($posts as $post)
                        @include('schoolmanagement::website.partials.post-card', ['post' => $post])
                    @endforeach
                </div>
                @if ($posts->hasPages())
                    <nav class="pagination" aria-label="صفحات">
                        @if ($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}" rel="prev">پچھلا</a>@endif
                        <span class="current ltr">{{ $posts->currentPage() }} / {{ $posts->lastPage() }}</span>
                        @if ($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}" rel="next">اگلا</a>@endif
                    </nav>
                @endif
            @endif
        </div>
    </section>
@endsection
