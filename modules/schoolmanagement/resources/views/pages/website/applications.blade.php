@php
    $labels = ['new' => bi('New'), 'contacted' => bi('Contacted'), 'admitted' => bi('Admitted'), 'rejected' => bi('Not admitted')];
    $badges = ['new' => 'badge-warning', 'contacted' => 'badge-info', 'admitted' => 'badge-success', 'rejected' => 'badge-default'];
@endphp
<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <x-card>
        <nav class="mb-3 flex flex-wrap gap-2" aria-label="{{ bi('Status') }}">
            <a href="{{ route('school.admissions.index') }}" @class(['btn btn-sm', 'btn-primary' => ! $status, 'btn-default' => $status])>{{ bi('All') }} ({{ $counts->sum() }})</a>
            @foreach ($labels as $key => $label)
                <a href="{{ route('school.admissions.index', ['status' => $key]) }}" @class(['btn btn-sm', 'btn-primary' => $status === $key, 'btn-default' => $status !== $key])>{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
            @endforeach
        </nav>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-start">
                <thead class="bg-gray-50 text-xs text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-2 text-start">#</th>
                        <th class="px-3 py-2 text-start">{{ bi('Student') }}</th>
                        <th class="px-3 py-2 text-start">{{ bi('Programme') }}</th>
                        <th class="px-3 py-2 text-start">{{ bi('Campus') }}</th>
                        <th class="px-3 py-2 text-start">{{ bi('Phone') }}</th>
                        <th class="px-3 py-2 text-start">{{ bi('Date') }}</th>
                        <th class="px-3 py-2 text-start">{{ bi('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700/50">
                            <td class="px-3 py-2 ltr">{{ $application->id }}</td>
                            <td class="px-3 py-2">
                                <a href="{{ route('school.admissions.show', $application->id) }}" class="font-medium text-primary">{{ $application->student_name }}</a>
                                <div class="text-xs text-gray-500">{{ $application->father_name }}</div>
                            </td>
                            <td class="px-3 py-2">{{ $programs[$application->program]['title'] ?? $application->program }}</td>
                            <td class="px-3 py-2">{{ $application->campus?->name ?? '—' }}</td>
                            <td class="px-3 py-2 ltr"><a href="tel:{{ $application->phone }}">{{ $application->phone }}</a></td>
                            <td class="px-3 py-2 ltr whitespace-nowrap">{{ $application->created_at->format('d/m/Y') }}</td>
                            <td class="px-3 py-2"><span class="badge {{ $badges[$application->status] ?? 'badge-default' }}">{{ $labels[$application->status] ?? $application->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-3 py-8 text-center text-gray-500">{{ bi('No applications yet. They arrive from the admission form on the website.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $applications->links() }}</div>
    </x-card>
</x-layouts.backend-layout>
