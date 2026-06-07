@extends('layouts.admin')

@section('title', 'Patents')
@section('page_title', 'Patents & IP')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $patents->total() }} patent records</p>
    <a href="{{ route('admin.patents.create') }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
        <i class="fas fa-plus mr-2"></i>Add Patent
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Title</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Inventors</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Patent No.</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Filing Date</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Technology</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($patents as $patent)
            @php
                $statusClasses = [
                    'Granted'           => 'bg-green-100 text-green-800',
                    'Commercialized'    => 'bg-blue-100 text-blue-800',
                    'Published'         => 'bg-purple-100 text-purple-800',
                    'Filed'             => 'bg-yellow-100 text-yellow-800',
                    'Under Examination' => 'bg-amber-100 text-amber-800',
                ];
                $cls = $statusClasses[$patent->patent_status] ?? 'bg-gray-100 text-gray-800';
            @endphp
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <p class="font-medium text-gray-800">{{ Str::limit($patent->title, 55) }}</p>
                    <p class="text-xs text-gray-400">{{ $patent->country }}</p>
                </td>
                <td class="px-6 py-4 text-gray-600 text-xs">{{ Str::limit($patent->inventors, 45) }}</td>
                <td class="px-6 py-4 text-gray-600 font-mono text-xs">{{ $patent->patent_no ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $patent->filing_date->format('M d, Y') }}</td>
                <td class="px-6 py-4 text-gray-600">{{ Str::limit($patent->technology, 30) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $cls }}">{{ $patent->patent_status }}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.patents.edit', $patent) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.patents.destroy', $patent) }}"
                              onsubmit="return confirm('Delete this patent record? This cannot be undone.')">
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
                <td colspan="7" class="px-6 py-12 text-center text-gray-400">No patents found. <a href="{{ route('admin.patents.create') }}" class="text-green-700 underline">Add one</a>.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $patents->links() }}</div>
</div>
@endsection