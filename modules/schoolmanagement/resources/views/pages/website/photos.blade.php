<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <div class="flex flex-col gap-4">
        <x-card>
            <form method="POST" action="{{ route('school.website.photos.store') }}" enctype="multipart/form-data" class="flex flex-wrap items-end gap-3">
                @csrf
                <div class="min-w-64 flex-1">
                    <label class="form-label" for="photos">{{ bi('Photos') }} <span class="text-red-500">*</span></label>
                    <input id="photos" type="file" name="photos[]" accept="image/*" multiple required class="form-control">
                    <p class="mt-1 text-xs text-gray-500">{{ bi('Up to 20 photos at once, 5 MB each.') }}</p>
                </div>
                <div class="min-w-64 flex-1">
                    <label class="form-label" for="photo-title">{{ bi('Title') }}</label>
                    <input id="photo-title" name="title" class="form-control" maxlength="191" placeholder="{{ bi('e.g. Annual ceremony 2026') }}">
                </div>
                <button type="submit" class="btn btn-primary"><iconify-icon icon="lucide:upload" width="16" aria-hidden="true"></iconify-icon> {{ bi('Upload') }}</button>
            </form>
            @if ($errors->any())
                <div class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700" role="alert">{{ $errors->first() }}</div>
            @endif
        </x-card>

        <x-card>
            @if ($photos->isEmpty())
                <p class="py-6 text-center text-sm text-gray-500">{{ bi('No photos yet.') }}</p>
            @else
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ($photos as $photo)
                        <figure class="relative overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                            <img src="{{ $photo->imageUrl() }}" alt="{{ $photo->title ?? '' }}" class="aspect-square w-full object-cover" loading="lazy">
                            <figcaption class="flex items-center justify-between gap-2 px-2 py-1 text-xs">
                                <span class="truncate">{{ $photo->title ?: '—' }}</span>
                                <form method="POST" action="{{ route('school.website.photos.destroy', $photo->id) }}" onsubmit="return confirm(@js(bi('Delete this photo?')))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs" aria-label="{{ bi('Delete') }}"><iconify-icon icon="lucide:trash-2" width="12" aria-hidden="true"></iconify-icon></button>
                                </form>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @endif
        </x-card>
    </div>
</x-layouts.backend-layout>
