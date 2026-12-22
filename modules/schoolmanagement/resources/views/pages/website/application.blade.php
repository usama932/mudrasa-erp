@php
    $labels = ['new' => bi('New'), 'contacted' => bi('Contacted'), 'admitted' => bi('Admitted'), 'rejected' => bi('Not admitted')];
    $rows = [
        bi('Programme') => $programs[$application->program]['title'] ?? $application->program,
        bi('Campus') => $application->campus?->name ?? '—',
        bi('Student Name') => $application->student_name,
        bi('Father Name') => $application->father_name,
        bi('Date of Birth') => $application->date_of_birth?->format('d/m/Y') ?? '—',
        bi('Paras') => $application->para_quantity !== null ? rtrim(rtrim((string) $application->para_quantity, '0'), '.') : '—',
        bi('Phone') => $application->phone,
        bi('WhatsApp No.') => $application->whatsapp ?: '—',
        bi('Address') => $application->address ?: '—',
        bi('Previous education') => $application->previous_education ?: '—',
        bi('Message') => $application->message ?: '—',
        bi('Received on') => $application->created_at->format('d/m/Y H:i'),
    ];
@endphp
<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <x-card class="lg:col-span-2">
            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach ($rows as $label => $value)
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</dt>
                        <dd class="whitespace-pre-line text-sm font-medium text-gray-900 dark:text-white">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
            <div class="mt-4 flex flex-wrap gap-2">
                <a href="tel:{{ $application->phone }}" class="btn btn-default"><iconify-icon icon="lucide:phone" width="16" aria-hidden="true"></iconify-icon> {{ bi('Call') }}</a>
                @if ($application->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', preg_replace('/^0/', '92', $application->whatsapp)) }}" target="_blank" rel="noopener" class="btn btn-default"><iconify-icon icon="mdi:whatsapp" width="16" aria-hidden="true"></iconify-icon> WhatsApp</a>
                @endif
                @can('school_student.create')
                    <a href="{{ route('school.students.create') }}" class="btn btn-primary"><iconify-icon icon="lucide:user-plus" width="16" aria-hidden="true"></iconify-icon> {{ bi('Admit as student') }}</a>
                @endcan
            </div>
        </x-card>

        <x-card>
            <x-slot name="header">{{ bi('Status') }}</x-slot>
            @can('school_admission.manage')
                <form method="POST" action="{{ route('school.admissions.update', $application->id) }}" class="flex flex-col gap-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="form-label" for="status">{{ bi('Status') }}</label>
                        <select id="status" name="status" class="form-control">
                            @foreach ($labels as $key => $label)
                                <option value="{{ $key }}" @selected($application->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-inputs.textarea name="notes" :label="bi('Notes')" :value="old('notes', $application->notes)" :rows="4" />
                    <button type="submit" class="btn btn-primary">{{ bi('Save') }}</button>
                </form>
            @else
                <p>{{ $labels[$application->status] ?? $application->status }}</p>
                @if ($application->notes)<p class="whitespace-pre-line text-sm text-gray-600">{{ $application->notes }}</p>@endif
            @endcan
        </x-card>
    </div>
</x-layouts.backend-layout>
