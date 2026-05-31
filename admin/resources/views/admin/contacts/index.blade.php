@extends('layouts.admin')

@section('title', 'Contact Submissions')
@section('page_title', 'Contact Submissions')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">{{ $contacts->total() }} total submissions</p>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Name</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Email</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Subject</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Date</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($contacts as $contact)
            <tr class="hover:bg-gray-50 {{ $contact->status === 'new' ? 'bg-green-50' : '' }}">
                <td class="px-6 py-4 font-medium text-gray-800">
                    {{ $contact->name }}
                    @if($contact->status === 'new')
                    <span class="ml-1 w-2 h-2 bg-green-500 rounded-full inline-block"></span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $contact->email }}</td>
                <td class="px-6 py-4 text-gray-600">{{ Str::limit($contact->subject, 40) }}</td>
                <td class="px-6 py-4 text-gray-400 text-xs">{{ $contact->created_at->format('M d, Y') }}</td>
                <td class="px-6 py-4">
                    @php
                        $colors = ['new' => 'green', 'in_progress' => 'yellow', 'resolved' => 'gray'];
                        $c = $colors[$contact->status] ?? 'gray';
                        $labels = ['new' => 'New', 'in_progress' => 'In Progress', 'resolved' => 'Resolved'];
                    @endphp
                    <span class="px-2 py-1 text-xs rounded-full bg-{{ $c }}-100 text-{{ $c }}-800">{{ $labels[$contact->status] ?? $contact->status }}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="text-blue-600 hover:text-blue-800 text-xs">
                            <i class="fas fa-eye mr-1"></i>View
                        </a>
                        <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" onsubmit="return confirm('Delete this submission?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-400">No contact submissions yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t">{{ $contacts->links() }}</div>
</div>
@endsection
