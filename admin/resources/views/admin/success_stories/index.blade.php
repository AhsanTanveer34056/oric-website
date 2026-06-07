@extends('layouts.admin')

@section('title', 'Success Stories')
@section('page_title', 'Success Stories')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $stories->total() }} stories</p>
    <a href="{{ route('admin.success-stories.create') }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
        <i class="fas fa-plus mr-2"></i>Add Story
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Title</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Researcher</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Faculty</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Patent Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($stories as $story)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        @if($story->image)
                        <img src="{{ Storage::url($story->image) }}" class="w-10 h-10 rounded-lg object-cover">
                        @else
                        <div class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-image text-gray-400"></i>
                        </div>
                        @endif
                        <p class="font-medium text-gray-800">{{ Str::limit($story->title, 45) }}</p>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $story->researcher_name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ Str::limit($story->faculty, 30) }}</td>
                <td class="px-6 py-4">
                    @if($story->patent_status)
                    @php
                        $psClasses = [
                            'Patent Filed'   => 'bg-green-100 text-green-800',
                            'Commercialized' => 'bg-blue-100 text-blue-800',
                            'Published'      => 'bg-purple-100 text-purple-800',
                            'Granted'        => 'bg-teal-100 text-teal-800',
                            'Filed'          => 'bg-yellow-100 text-yellow-800',
                        ];
                        $psc = $psClasses[$story->patent_status] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="px-2 py-1 text-xs rounded-full {{ $psc }}">{{ $story->patent_status }}</span>
                    @else
                    <span class="text-gray-400 text-xs">—</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $story->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($story->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.success-stories.edit', $story) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.success-stories.destroy', $story) }}"
                              onsubmit="return confirm('Delete this story? This cannot be undone.')">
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
                <td colspan="6" class="px-6 py-12 text-center text-gray-400">No stories found. <a href="{{ route('admin.success-stories.create') }}" class="text-green-700 underline">Add one</a>.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $stories->links() }}</div>
</div>
@endsection
