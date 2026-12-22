{{-- One programme. $program from WebsiteService::programs(). --}}
<article class="card program-card">
    <div class="card-body">
        <span class="program-icon"><iconify-icon icon="{{ $program['icon'] }}" aria-hidden="true"></iconify-icon></span>
        <h3>{{ $program['title'] }}</h3>
        <p>{{ $program['summary'] }}</p>
        <ul class="ticks">
            @foreach ($program['points'] as $point)
                <li>{{ $point }}</li>
            @endforeach
        </ul>
        <a class="more" href="{{ route('website.program', $program['slug']) }}">
            مزید تفصیل <span class="sr-only">— {{ $program['title'] }}</span>
            <iconify-icon icon="lucide:arrow-left" aria-hidden="true"></iconify-icon>
        </a>
    </div>
</article>
