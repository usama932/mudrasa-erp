@extends('schoolmanagement::website.layout')

@section('title', $post->title)
@section('description', \Illuminate\Support\Str::limit($post->body, 155))
@if ($post->imageUrl())
    @section('image', $post->imageUrl())
@endif

@section('content')
    @include('schoolmanagement::website.partials.page-head', ['title' => $post->title, 'crumbs' => ['خبریں' => route('website.news'), \Illuminate\Support\Str::limit($post->title, 40) => null]])

    <section class="section">
        <article class="wrap narrow">
            <time class="post-date ltr" datetime="{{ $post->published_on->toDateString() }}">{{ $post->published_on->format('d/m/Y') }}</time>
            @if ($post->imageUrl())
                <img src="{{ $post->imageUrl() }}" alt="" style="width: 100%; border-radius: var(--radius); margin: 12px 0 20px">
            @endif
            <div class="post-body">{{ $post->body }}</div>
        </article>
    </section>

    @if ($more->isNotEmpty())
        <section class="section alt" aria-labelledby="more-title">
            <div class="wrap">
                <div class="section-head"><h2 id="more-title">مزید خبریں</h2><span class="ornament" aria-hidden="true"></span></div>
                <div class="grid grid-3">
                    @foreach ($more as $item)
                        @include('schoolmanagement::website.partials.post-card', ['post' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
