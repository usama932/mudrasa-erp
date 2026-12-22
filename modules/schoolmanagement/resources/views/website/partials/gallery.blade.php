{{-- Photo grid. $photos; each opens full size. --}}
<div class="gallery">
    @foreach ($photos as $photo)
        <a href="{{ $photo->imageUrl() }}" target="_blank" rel="noopener" aria-label="{{ $photo->title ?: 'تصویر' }} — بڑی کر کے دیکھیں">
            <img src="{{ $photo->imageUrl() }}" alt="{{ $photo->title ?? '' }}" loading="lazy">
            @if ($photo->title)
                <span aria-hidden="true">{{ $photo->title }}</span>
            @endif
        </a>
    @endforeach
</div>
