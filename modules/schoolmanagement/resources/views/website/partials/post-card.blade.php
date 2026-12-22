{{-- One news item. $post --}}
<article class="card post-card">
    @if ($post->imageUrl())
        <img src="{{ $post->imageUrl() }}" alt="" loading="lazy">
    @else
        <div class="post-placeholder" aria-hidden="true"><iconify-icon icon="lucide:megaphone"></iconify-icon></div>
    @endif
    <div class="card-body">
        <time class="post-date ltr" datetime="{{ $post->published_on->toDateString() }}">{{ $post->published_on->format('d/m/Y') }}</time>
        <h3><a href="{{ route('website.post', $post->id) }}" style="color: inherit; text-decoration: none">{{ $post->title }}</a></h3>
        <p>{{ \Illuminate\Support\Str::limit($post->body, 140) }}</p>
        <a class="more" href="{{ route('website.post', $post->id) }}" aria-label="مکمل پڑھیں: {{ $post->title }}">مکمل پڑھیں <iconify-icon icon="lucide:arrow-left" aria-hidden="true"></iconify-icon></a>
    </div>
</article>
