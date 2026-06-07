@extends('layouts.admin')

@section('title', 'Funding Opportunities')
@section('page_title', 'Funding Opportunities')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $opportunities->total() }} opportunities</p>
    <a href="{{ route('admin.funding.create') }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
        <i class="fas fa-plus mr-2"></i>Add Opportunity
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Title</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Organization</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Deadline</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Budget (PKR)</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($opportunities as $opp)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <p class="font-medium text-gray-800">{{ Str::limit($opp->title, 50) }}</p>
                    @if($opp->application_link)
                    <a href="{{ $opp->application_link }}" target="_blank" class="text-xs text-blue-500 hover:underline">Apply link</a>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $opp->organization }}</td>
                <td class="px-6 py-4 {{ $opp->deadline->isPast() ? 'text-red-500' : 'text-gray-600' }}">
                    {{ $opp->deadline->format('M d, Y') }}
                    @if(!$opp->deadline->isPast())
                    <span class="text-xs text-gray-400 block">{{ $opp->deadline->diffForHumans() }}</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $opp->budget ? number_format($opp->budget) : '—' }}</td>
                <td class="px-6 py-4">
                    @php
                        $statusClasses = [
                            'active'   => 'bg-green-100 text-green-800',
                            'closed'   => 'bg-red-100 text-red-800',
                            'upcoming' => 'bg-blue-100 text-blue-800',
                        ];
                        $sc = $statusClasses[$opp->status] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="px-2 py-1 text-xs rounded-full {{ $sc }}">{{ ucfirst($opp->status) }}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.funding.edit', $opp) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.funding.destroy', $opp) }}"
                              onsubmit="return confirm('Delete this opportunity? This cannot be undone.')">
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
                <td colspan="6" class="px-6 py-12 text-center text-gray-400">No opportunities found. <a href="{{ route('admin.funding.create') }}" class="text-green-700 underline">Add one</a>.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $opportunities->links() }}</div>
</div>
@endsection
