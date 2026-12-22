<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <x-card>
        <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-4" data-prevent-unsaved-changes
              action="{{ $post ? route('school.website.posts.update', $post->id) : route('school.website.posts.store') }}">
            @csrf
            @if ($post)
                @method('PUT')
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700" role="alert">
                    <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <x-inputs.input name="title" :label="bi('Title')" :value="old('title', $post?->title)" required maxlength="191" />

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-inputs.date-picker class="form-input" name="published_on" :label="bi('Date')" :value="old('published_on', $post?->published_on?->toDateString() ?? now()->toDateString())" required />
                <div>
                    <label class="form-label" for="is_published">{{ bi('Status') }}</label>
                    <select id="is_published" name="is_published" class="form-control">
                        <option value="1" @selected(old('is_published', $post?->is_published ?? true))>{{ bi('Published') }}</option>
                        <option value="0" @selected(! old('is_published', $post?->is_published ?? true))>{{ bi('Draft') }}</option>
                    </select>
                </div>
            </div>

            <x-inputs.textarea name="body" :label="bi('Details')" :value="old('body', $post?->body)" :rows="8" required />

            <div>
                <label class="form-label" for="image">{{ bi('Image') }}</label>
                @if ($post?->imageUrl())
                    <img src="{{ $post->imageUrl() }}" alt="" class="mb-2 max-h-40 rounded">
                    <label class="mb-2 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_image" value="1" class="form-checkbox"> {{ bi('Remove image') }}</label>
                @endif
                <input id="image" type="file" name="image" accept="image/*" class="form-control">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">{{ bi('Save') }}</button>
                <a href="{{ route('school.website.posts.index') }}" class="btn btn-default">{{ bi('Cancel') }}</a>
            </div>
        </form>
    </x-card>
</x-layouts.backend-layout>
