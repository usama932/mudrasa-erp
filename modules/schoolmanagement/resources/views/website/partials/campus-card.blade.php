{{-- One campus. $campus from WebsiteService::campuses(). --}}
<article class="card campus-card">
    <div class="card-body">
        <span class="campus-tag">{{ $campus['label'] }}</span>
        <h3>{{ $campus['name'] }}</h3>
        <span class="contact-line"><iconify-icon icon="lucide:map-pin" aria-hidden="true"></iconify-icon> <bdi>{{ $campus['address'] }}</bdi></span>
        @if ($campus['classes'])
            <span class="contact-line"><iconify-icon icon="lucide:school" aria-hidden="true"></iconify-icon> شعبۂ حفظ کی {{ $campus['classes'] }} جماعتیں</span>
        @endif
        @if ($campus['phone'])
            <a class="contact-line" href="tel:{{ preg_replace('/[^0-9+]/', '', $campus['phone']) }}"><iconify-icon icon="lucide:phone" aria-hidden="true"></iconify-icon> <span class="ltr">{{ $campus['phone'] }}</span></a>
        @endif
        @if ($campus['mobile'])
            <a class="contact-line" href="tel:{{ preg_replace('/[^0-9+]/', '', $campus['mobile']) }}"><iconify-icon icon="lucide:smartphone" aria-hidden="true"></iconify-icon> <span class="ltr">{{ $campus['mobile'] }}</span></a>
        @endif
        <a class="more" href="{{ $campus['map'] }}" target="_blank" rel="noopener">نقشے میں دیکھیں <iconify-icon icon="lucide:external-link" aria-hidden="true"></iconify-icon></a>
    </div>
</article>
