@extends('layouts.admin')

@section('title', 'Startups & Incubation')
@section('page_title', 'Startups & Incubation')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $startups->total() }} startups</p>
    <a href="{{ route('admin.startups.create') }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
        <i class="fas fa-plus mr-2"></i>Add Startup
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Startup</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Founder</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Focus</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Funding</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Active</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($startups as $startup)
            @php
                $statusClasses = [
                    'Incubated' => 'bg-green-100 text-green-800',
                    'Graduated' => 'bg-blue-100 text-blue-800',
                    'Alumni'    => 'bg-purple-100 text-purple-800',
                ];
                $fundingClasses = [
                    'Pre-seed'   => 'bg-gray-100 text-gray-700',
                    'Seed'       => 'bg-amber-100 text-amber-800',
                    'Series A'   => 'bg-blue-100 text-blue-800',
                    'Series B'   => 'bg-indigo-100 text-indigo-800',
                    'Bootstrapped' => 'bg-teal-100 text-teal-800',
                ];
                $sc = $statusClasses[$startup->status] ?? 'bg-gray-100 text-gray-700';
                $fc = $fundingClasses[$startup->funding_stage] ?? 'bg-gray-100 text-gray-700';
            @endphp
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <p class="font-medium text-gray-800">{{ $startup->name }}</p>
                    @if($startup->website)
                    <a href="{{ $startup->website }}" target="_blank" class="text-xs text-blue-500 hover:underline">Website</a>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $startup->founder }}</td>
                <td class="px-6 py-4 text-gray-600">{{ Str::limit($startup->focus, 40) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $fc }}">{{ $startup->funding_stage }}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $sc }}">{{ $startup->status }}</span>
                </td>
                <td class="px-6 py-4">
                    @if($startup->is_active)
                    <span class="w-2 h-2 bg-green-500 rounded-full inline-block"></span>
                    @else
                    <span class="w-2 h-2 bg-gray-300 rounded-full inline-block"></span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.startups.edit', $startup) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.startups.destroy', $startup) }}"
                              onsubmit="return confirm('Delete this startup? This cannot be undone.')">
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
                <td colspan="7" class="px-6 py-12 text-center text-gray-400">No startups found. <a href="{{ route('admin.startups.create') }}" class="text-green-700 underline">Add one</a>.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $startups->links() }}</div>
</div>
@endsection