@php
    // Breadcrumb for search results: home, the crumbs, and this page.
    $trail = collect([['name' => 'صفحۂ اوّل', 'item' => route('website.home')]])
        ->merge(collect($crumbs ?? [])->map(fn ($url, $label) => ['name' => $label, 'item' => $url ?: url()->current()])->values());
    $breadcrumbLd = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $trail->values()->map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'], 'item' => $c['item']])->all(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
@endphp
<script type="application/ld+json">{!! $breadcrumbLd !!}</script>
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
