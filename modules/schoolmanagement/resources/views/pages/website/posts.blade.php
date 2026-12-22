<x-layouts.backend-layout :breadcrumbs="$breadcrumbs">
    <x-card>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-start">
                <thead class="bg-gray-50 text-xs text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-2 text-start">{{ bi('Title') }}</th>
                        <th class="px-3 py-2 text-start">{{ bi('Date') }}</th>
                        <th class="px-3 py-2 text-start">{{ bi('Status') }}</th>
                        <th class="px-3 py-2 text-start">{{ bi('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <td class="px-3 py-2 font-medium text-gray-900 dark:text-white">{{ $post->title }}</td>
                            <td class="px-3 py-2 ltr">{{ $post->published_on->format('d/m/Y') }}</td>
                            <td class="px-3 py-2">
                                @if ($post->is_published)
                                    <span class="badge badge-success">{{ bi('Published') }}</span>
                                @else
                                    <span class="badge badge-default">{{ bi('Draft') }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('school.website.posts.edit', $post->id) }}" class="btn btn-default btn-xs" title="{{ bi('Edit') }}" aria-label="{{ bi('Edit') }}: {{ $post->title }}"><iconify-icon icon="lucide:pencil" width="14" aria-hidden="true"></iconify-icon></a>
                                    <form method="POST" action="{{ route('school.website.posts.destroy', $post->id) }}" onsubmit="return confirm(@js(bi('Delete this post?')))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs" title="{{ bi('Delete') }}" aria-label="{{ bi('Delete') }}: {{ $post->title }}"><iconify-icon icon="lucide:trash-2" width="14" aria-hidden="true"></iconify-icon></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3 py-8 text-center text-gray-500">{{ bi('No news yet. Add the first announcement.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $posts->links() }}</div>
    </x-card>
</x-layouts.backend-layout>
