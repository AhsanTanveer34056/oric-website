@extends('layouts.admin')

@section('title', 'News & Announcements')
@section('page_title', 'News & Announcements')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $news->total() }} items</p>
    <a href="{{ route('admin.news.create') }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
        <i class="fas fa-plus mr-2"></i>Add News
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Title</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Type</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Publish Date</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Featured</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($news as $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        @if($item->image)
                        <img src="{{ Storage::url($item->image) }}" class="w-10 h-10 rounded object-cover">
                        @endif
                        <p class="font-medium text-gray-800">{{ Str::limit($item->title, 50) }}</p>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 bg-indigo-100 text-indigo-800 text-xs rounded-full">{{ ucfirst($item->type) }}</span>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $item->publish_date->format('M d, Y') }}</td>
                <td class="px-6 py-4">
                    @if($item->featured)
                    <span class="text-yellow-500"><i class="fas fa-star"></i></span>
                    @else
                    <span class="text-gray-300"><i class="far fa-star"></i></span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $item->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.news.edit', $item) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.news.destroy', $item) }}"
                              onsubmit="return confirm('Delete this news item? This cannot be undone.')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-400">No news items. <a href="{{ route('admin.news.create') }}" class="text-green-700 underline">Add one</a>.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $news->links() }}</div>
</div>
@endsection
