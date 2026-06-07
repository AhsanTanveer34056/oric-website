@extends('layouts.admin')

@section('title', 'Activity Logs')
@section('page_title', 'Activity Logs')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $logs->total() }} log entries</p>
    <form method="POST" action="{{ route('admin.activity.clear') }}" onsubmit="return confirm('Clear ALL activity logs? This cannot be undone.')">
        @csrf @method('DELETE')
        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition text-sm">
            <i class="fas fa-trash mr-2"></i>Clear All Logs
        </button>
    </form>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">User</label>
            <select name="user_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                <option value="">All Users</option>
                @foreach($users as $u)
                <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">Action Keyword</label>
            <input type="text" name="action" value="{{ request('action') }}"
                   placeholder="e.g. login, create, delete"
                   class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
        </div>
        <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition text-sm">
            <i class="fas fa-filter mr-1"></i>Filter
        </button>
        @if(request('user_id') || request('action'))
        <a href="{{ route('admin.activity.index') }}" class="border border-gray-300 text-gray-600 px-4 py-2 rounded-lg hover:bg-gray-50 transition text-sm">
            <i class="fas fa-times mr-1"></i>Clear
        </a>
        @endif
    </form>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Time</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">User</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Action</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Details</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">IP Address</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($logs as $log)
            @php
                $actionColors = [
                    'login'   => 'bg-green-100 text-green-800',
                    'logout'  => 'bg-gray-100 text-gray-700',
                    'create'  => 'bg-blue-100 text-blue-800',
                    'update'  => 'bg-yellow-100 text-yellow-800',
                    'delete'  => 'bg-red-100 text-red-800',
                    'view'    => 'bg-purple-100 text-purple-800',
                    'export'  => 'bg-indigo-100 text-indigo-800',
                ];
                $actionKey = strtolower(explode(' ', $log->action)[0]);
                $ac = $actionColors[$actionKey] ?? 'bg-gray-100 text-gray-700';
            @endphp
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                    <p class="text-xs">{{ $log->created_at->format('M d, Y') }}</p>
                    <p class="text-xs text-gray-400">{{ $log->created_at->format('H:i:s') }}</p>
                </td>
                <td class="px-6 py-4">
                    @if($log->user)
                    <p class="font-medium text-gray-800">{{ $log->user->name }}</p>
                    <p class="text-xs text-gray-400">{{ ucwords(str_replace('_', ' ', $log->user->role)) }}</p>
                    @else
                    <span class="text-gray-400 text-xs italic">System / Deleted user</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $ac }}">{{ $log->action }}</span>
                </td>
                <td class="px-6 py-4 text-gray-600 max-w-xs">
                    <p class="truncate text-xs" title="{{ $log->details }}">{{ $log->details ?? '—' }}</p>
                </td>
                <td class="px-6 py-4 text-gray-500 font-mono text-xs">{{ $log->ip_address ?? '—' }}</td>
                <td class="px-6 py-4">
                    <form method="POST" action="{{ route('admin.activity.destroy', $log) }}"
                          onsubmit="return confirm('Delete this log entry?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                    <i class="fas fa-history text-3xl mb-2 block opacity-40"></i>
                    No activity logs found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $logs->links() }}</div>
</div>
@endsection