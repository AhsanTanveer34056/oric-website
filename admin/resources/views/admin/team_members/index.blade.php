@extends('layouts.admin')

@section('title', 'Team Members')
@section('page_title', 'Team Members')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $members->total() }} members</p>
    <a href="{{ route('admin.team-members.create') }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
        <i class="fas fa-plus mr-2"></i>Add Member
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Member</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Designation</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Role</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Email</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Active</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($members as $member)
            @php
                $roleClasses = [
                    'leadership'  => 'bg-purple-100 text-purple-800',
                    'team'        => 'bg-green-100 text-green-800',
                    'coordinator' => 'bg-blue-100 text-blue-800',
                ];
                $rc = $roleClasses[$member->role] ?? 'bg-gray-100 text-gray-700';
            @endphp
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        @if($member->image)
                        <img src="{{ Storage::url($member->image) }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                        @else
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-green-600 text-xs"></i>
                        </div>
                        @endif
                        <span class="font-medium text-gray-800">{{ $member->name }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $member->designation }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $rc }}">{{ ucfirst($member->role) }}</span>
                </td>
                <td class="px-6 py-4 text-gray-500 text-xs">{{ $member->email ?? '—' }}</td>
                <td class="px-6 py-4">
                    @if($member->is_active)
                    <span class="w-2 h-2 bg-green-500 rounded-full inline-block"></span>
                    @else
                    <span class="w-2 h-2 bg-gray-300 rounded-full inline-block"></span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.team-members.edit', $member) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.team-members.destroy', $member) }}"
                              onsubmit="return confirm('Delete this team member? This cannot be undone.')">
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
                <td colspan="6" class="px-6 py-12 text-center text-gray-400">No team members yet. <a href="{{ route('admin.team-members.create') }}" class="text-green-700 underline">Add one</a>.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $members->links() }}</div>
</div>
@endsection