{{-- Title band of an inner page. $title, $crumbs (label => url, the last one without url). --}}
<section class="page-head">
    <div class="wrap">
        <h1>{{ $title }}</h1>
        <nav aria-label="آپ یہاں ہیں">
            <ol class="crumbs">
                <li><a href="{{ route('website.home') }}">صفحۂ اوّل</a></li>
                @foreach ($crumbs ?? [] as $label => $url)
                    <li>@if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif</li>
                @endforeach
            </ol>
        </nav>
    </div>
</section>
