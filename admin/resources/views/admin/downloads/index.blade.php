@extends('layouts.admin')

@section('title', 'Downloads')
@section('page_title', 'Downloads & Resources')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $downloads->total() }} files</p>
    <a href="{{ route('admin.downloads.create') }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
        <i class="fas fa-plus mr-2"></i>Add File
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Title</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Category</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">File / Link</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Size</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Downloads</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($downloads as $dl)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <p class="font-medium text-gray-800">{{ Str::limit($dl->title, 55) }}</p>
                    @if($dl->description)
                    <p class="text-xs text-gray-400">{{ Str::limit($dl->description, 70) }}</p>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $dl->category }}</td>
                <td class="px-6 py-4">
                    @if($dl->file_path)
                    <a href="{{ Storage::url($dl->file_path) }}" target="_blank" class="text-blue-600 hover:underline text-xs inline-flex items-center gap-1">
                        <i class="fas fa-download"></i>
                        {{ strtoupper($dl->file_type ?? 'FILE') }}
                    </a>
                    @elseif($dl->external_link)
                    <a href="{{ $dl->external_link }}" target="_blank" class="text-blue-600 hover:underline text-xs inline-flex items-center gap-1">
                        <i class="fas fa-external-link-alt"></i>Link
                    </a>
                    @else
                    <span class="text-gray-400 text-xs">—</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-500 text-xs">{{ $dl->file_size_formatted }}</td>
                <td class="px-6 py-4 text-gray-600">{{ number_format($dl->download_count) }}</td>
                <td class="px-6 py-4">
                    @php $sc = $dl->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700'; @endphp
                    <span class="px-2 py-1 text-xs rounded-full {{ $sc }}">{{ ucfirst($dl->status) }}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.downloads.edit', $dl) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.downloads.destroy', $dl) }}"
                              onsubmit="return confirm('Delete this download? This cannot be undone.')">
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
                <td colspan="7" class="px-6 py-12 text-center text-gray-400">No downloads found. <a href="{{ route('admin.downloads.create') }}" class="text-green-700 underline">Add one</a>.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $downloads->links() }}</div>
</div>
@endsection