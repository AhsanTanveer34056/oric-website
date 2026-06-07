@extends('layouts.admin')

@section('title', 'Research Projects')
@section('page_title', 'Research Projects')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $projects->total() }} total projects</p>
    <a href="{{ route('admin.projects.create') }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
        <i class="fas fa-plus mr-2"></i>Add Project
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Title</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">PI Name</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Faculty</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Budget (PKR)</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Duration</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($projects as $project)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <p class="font-medium text-gray-800">{{ Str::limit($project->title, 50) }}</p>
                    <p class="text-xs text-gray-400">{{ $project->funding_source }}</p>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $project->pi_name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ Str::limit($project->faculty, 25) }}</td>
                <td class="px-6 py-4 text-gray-600">{{ number_format($project->budget) }}</td>
                <td class="px-6 py-4 text-gray-600 text-xs">
                    {{ $project->start_date->format('M Y') }} – {{ $project->end_date->format('M Y') }}
                </td>
                <td class="px-6 py-4">
                    @php
                        $statusClasses = [
                            'active'    => 'bg-green-100 text-green-800',
                            'completed' => 'bg-blue-100 text-blue-800',
                            'pending'   => 'bg-yellow-100 text-yellow-800',
                        ];
                        $sc = $statusClasses[$project->status] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="px-2 py-1 text-xs rounded-full {{ $sc }}">{{ ucfirst($project->status) }}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.projects.edit', $project) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                              onsubmit="return confirm('Delete this project? This cannot be undone.')">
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
                <td colspan="7" class="px-6 py-12 text-center text-gray-400">No projects found. <a href="{{ route('admin.projects.create') }}" class="text-green-700 underline">Add one</a>.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $projects->links() }}</div>
</div>
@endsection
