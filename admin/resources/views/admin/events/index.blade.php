@extends('layouts.admin')

@section('title', 'Events')
@section('page_title', 'Events')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $events->total() }} total events</p>
    <a href="{{ route('admin.events.create') }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
        <i class="fas fa-plus mr-2"></i>Add Event
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-max text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Title</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Type</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Date</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Venue</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Seats</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($events as $event)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <p class="font-medium text-gray-800">{{ Str::limit($event->title, 50) }}</p>
                    @if($event->image)
                    <span class="text-xs text-green-600"><i class="fas fa-image mr-1"></i>Has image</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @php
                        $typeClasses = [
                            'workshop'   => 'bg-blue-100 text-blue-800',
                            'seminar'    => 'bg-purple-100 text-purple-800',
                            'conference' => 'bg-indigo-100 text-indigo-800',
                        ];
                        $tc = $typeClasses[$event->type] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="px-2 py-1 text-xs rounded-full {{ $tc }}">{{ ucfirst($event->type) }}</span>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $event->event_date->format('M d, Y') }}</td>
                <td class="px-6 py-4 text-gray-600">{{ Str::limit($event->venue, 30) }}</td>
                <td class="px-6 py-4 text-gray-600">
                    @if($event->seats){{ $event->registered ?? 0 }}/{{ $event->seats }}@else—@endif
                </td>
                <td class="px-6 py-4">
                    @php
                        $statusClasses = [
                            'Open'        => 'bg-green-100 text-green-800',
                            'Upcoming'    => 'bg-blue-100 text-blue-800',
                            'Almost Full' => 'bg-orange-100 text-orange-800',
                            'Closed'      => 'bg-gray-100 text-gray-800',
                            'upcoming'    => 'bg-blue-100 text-blue-800',
                            'ongoing'     => 'bg-green-100 text-green-800',
                            'completed'   => 'bg-gray-100 text-gray-800',
                            'cancelled'   => 'bg-red-100 text-red-800',
                        ];
                        $sc = $statusClasses[$event->status] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="px-2 py-1 text-xs rounded-full {{ $sc }}">{{ $event->status }}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.events.edit', $event) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}"
                              onsubmit="return confirm('Delete this event? This cannot be undone.')">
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
                <td colspan="7" class="px-6 py-12 text-center text-gray-400">No events found. <a href="{{ route('admin.events.create') }}" class="text-green-700 underline">Add one</a>.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $events->links() }}</div>
</div>
@endsection
