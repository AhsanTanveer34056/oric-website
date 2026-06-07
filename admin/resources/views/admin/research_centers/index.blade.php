@extends('layouts.admin')

@section('title', 'Research Centers')
@section('page_title', 'Research Centers')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $centers->total() }} centers</p>
    <a href="{{ route('admin.research-centers.create') }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
        <i class="fas fa-plus mr-2"></i>Add Center
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Name</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Director</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Faculty</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Est.</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Contact</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Active</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($centers as $center)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <p class="font-medium text-gray-800">{{ $center->name }}</p>
                    @if($center->short_name)
                    <p class="text-xs text-gray-400">{{ $center->short_name }}</p>
                    @endif
                    @if($center->website)
                    <a href="{{ $center->website }}" target="_blank" class="text-xs text-blue-500 hover:underline">Website</a>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $center->director ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $center->faculty ? Str::limit($center->faculty, 30) : '—' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $center->established_year ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-500 text-xs">
                    @if($center->email)<p>{{ $center->email }}</p>@endif
                    @if($center->phone)<p>{{ $center->phone }}</p>@endif
                    @if(!$center->email && !$center->phone)—@endif
                </td>
                <td class="px-6 py-4">
                    @if($center->is_active)
                    <span class="w-2 h-2 bg-green-500 rounded-full inline-block"></span>
                    @else
                    <span class="w-2 h-2 bg-gray-300 rounded-full inline-block"></span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.research-centers.edit', $center) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.research-centers.destroy', $center) }}"
                              onsubmit="return confirm('Delete this research center? This cannot be undone.')">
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
                <td colspan="7" class="px-6 py-12 text-center text-gray-400">No research centers found. <a href="{{ route('admin.research-centers.create') }}" class="text-green-700 underline">Add one</a>.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $centers->links() }}</div>
</div>
@endsection