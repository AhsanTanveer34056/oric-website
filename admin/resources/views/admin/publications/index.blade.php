@extends('layouts.admin')

@section('title', 'Publications')
@section('page_title', 'Publications')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <p class="text-gray-500 text-sm">{{ $publications->total() }} total publications</p>
    </div>
    <a href="{{ route('admin.publications.create') }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
        <i class="fas fa-plus mr-2"></i>Add Publication
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Title</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Authors</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Journal</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Year</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">File</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($publications as $pub)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 max-w-xs">
                    <p class="font-medium text-gray-800 truncate" title="{{ $pub->title }}">{{ Str::limit($pub->title, 60) }}</p>
                    @if($pub->doi)
                    <p class="text-xs text-gray-400">DOI: {{ $pub->doi }}</p>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600 whitespace-nowrap">{{ Str::limit($pub->authors, 40) }}</td>
                <td class="px-6 py-4 text-gray-600 whitespace-nowrap">{{ Str::limit($pub->journal ?? '—', 35) }}</td>
                <td class="px-6 py-4 text-gray-600 whitespace-nowrap">{{ $pub->year }}</td>
                <td class="px-6 py-4">
                    @php
                        $statusClasses = [
                            'published' => 'bg-green-100 text-green-800',
                            'pending'   => 'bg-yellow-100 text-yellow-800',
                            'rejected'  => 'bg-red-100 text-red-800',
                        ];
                        $sc = $statusClasses[$pub->status] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="px-2 py-1 text-xs rounded-full {{ $sc }}">{{ ucfirst($pub->status) }}</span>
                </td>
                <td class="px-6 py-4">
                    @if($pub->file_path)
                    <a href="{{ Storage::url($pub->file_path) }}" target="_blank" class="text-blue-600 hover:underline text-xs">
                        <i class="fas fa-file-pdf mr-1"></i>View
                    </a>
                    @else
                    <span class="text-gray-400 text-xs">—</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.publications.edit', $pub) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.publications.destroy', $pub) }}"
                              onsubmit="return confirm('Delete this publication? This cannot be undone.')">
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
                <td colspan="7" class="px-6 py-12 text-center text-gray-400">No publications found. <a href="{{ route('admin.publications.create') }}" class="text-green-700 underline">Add one</a>.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $publications->links() }}</div>
</div>
@endsection
