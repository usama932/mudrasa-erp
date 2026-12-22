<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <form method="POST" action="{{ route('school.website.settings.update') }}" class="flex flex-col gap-4" data-prevent-unsaved-changes>
        @csrf
        @method('PUT')

        <x-card>
            <x-slot name="header">{{ bi('General') }}</x-slot>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="form-label" for="website_announcement">{{ bi('Announcement bar') }}</label>
                    <input id="website_announcement" name="website_announcement" class="form-control" maxlength="300" value="{{ old('website_announcement', $values['website_announcement']) }}" placeholder="{{ bi('e.g. Admissions open for the new year') }}">
                    <p class="mt-1 text-xs text-gray-500">{{ bi('Shown at the very top of every page. Leave empty to show "Admissions open" while admissions are open.') }}</p>
                </div>
                <div>
                    <label class="form-label" for="website_admissions_open">{{ bi('Online admission form') }}</label>
                    <select id="website_admissions_open" name="website_admissions_open" class="form-control">
                        <option value="1" @selected(old('website_admissions_open', $values['website_admissions_open'] ?? '1') === '1')>{{ bi('Open') }}</option>
                        <option value="0" @selected(old('website_admissions_open', $values['website_admissions_open'] ?? '1') === '0')>{{ bi('Closed') }}</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="website_office_hours">{{ bi('Office hours') }}</label>
                    <textarea id="website_office_hours" name="website_office_hours" rows="2" class="form-control-textarea" maxlength="500">{{ old('website_office_hours', $values['website_office_hours']) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="form-label" for="website_about">{{ bi('About the madrasa') }}</label>
                    <textarea id="website_about" name="website_about" rows="5" class="form-control-textarea" maxlength="5000">{{ old('website_about', $values['website_about']) }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">{{ bi('Shown on the home and About pages. Leave an empty line between paragraphs.') }}</p>
                </div>
            </div>
        </x-card>

        <x-card>
            <x-slot name="header">{{ bi('Message of the head') }}</x-slot>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="form-label" for="website_head_name">{{ bi('Name') }}</label>
                    <input id="website_head_name" name="website_head_name" class="form-control" maxlength="191" value="{{ old('website_head_name', $values['website_head_name']) }}">
                </div>
                <div>
                    <label class="form-label" for="website_head_title">{{ bi('Title') }}</label>
                    <input id="website_head_title" name="website_head_title" class="form-control" maxlength="191" value="{{ old('website_head_title', $values['website_head_title']) }}" placeholder="مہتمم">
                </div>
                <div class="md:col-span-2">
                    <label class="form-label" for="website_head_message">{{ bi('Message') }}</label>
                    <textarea id="website_head_message" name="website_head_message" rows="5" class="form-control-textarea" maxlength="5000">{{ old('website_head_message', $values['website_head_message']) }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">{{ bi('Leave empty to hide this section.') }}</p>
                </div>
            </div>
        </x-card>

        <x-card>
            <x-slot name="header">{{ bi('Programme details') }}</x-slot>
            <p class="mb-3 text-sm text-gray-500">{{ bi('Timings, fees, age and other details, one per line. They appear on each programme page.') }}</p>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ($programs as $slug => $program)
                    <div>
                        <label class="form-label" for="website_program_{{ $slug }}">{{ $program['title'] }}</label>
                        <textarea id="website_program_{{ $slug }}" name="website_program_{{ $slug }}" rows="5" class="form-control-textarea" maxlength="2000" placeholder="اوقات: صبح 7 بجے سے دوپہر 1 بجے تک">{{ old('website_program_' . $slug, $values['website_program_' . $slug]) }}</textarea>
                    </div>
                @endforeach
            </div>
        </x-card>

        <x-card>
            <x-slot name="header">{{ bi('Contact & social links') }}</x-slot>
            <p class="mb-3 text-sm text-gray-500">{{ bi('Campus addresses and phones come from the receipt letterhead (config/receipt.php).') }}</p>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach (['website_whatsapp' => ['WhatsApp No.', 'tel', '0300-1234567'], 'website_email' => ['Email', 'email', 'info@example.com'], 'website_facebook' => ['Facebook', 'url', 'https://facebook.com/...'], 'website_youtube' => ['YouTube', 'url', 'https://youtube.com/...'], 'website_instagram' => ['Instagram', 'url', 'https://instagram.com/...']] as $key => [$label, $type, $placeholder])
                    <div>
                        <label class="form-label" for="{{ $key }}">{{ bi($label) }}</label>
                        <input id="{{ $key }}" name="{{ $key }}" type="{{ $type }}" dir="ltr" class="form-control" value="{{ old($key, $values[$key]) }}" placeholder="{{ $placeholder }}">
                        @error($key)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
        </x-card>

        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">{{ bi('Save') }}</button>
            <a href="{{ route('website.home') }}" target="_blank" rel="noopener" class="btn btn-default">{{ bi('View Website') }}</a>
        </div>
    </form>
</x-layouts.backend-layout>
