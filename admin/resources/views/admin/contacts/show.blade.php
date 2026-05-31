@extends('layouts.admin')

@section('title', 'Contact Submission')
@section('page_title', 'Contact Submission')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-md p-8 mb-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h3 class="text-xl font-bold text-gray-800">{{ $contact->name }}</h3>
                <p class="text-gray-500 text-sm">{{ $contact->created_at->format('F j, Y \a\t g:i A') }}</p>
            </div>
            @php
                $colors = ['new' => 'green', 'in_progress' => 'yellow', 'resolved' => 'gray'];
                $c = $colors[$contact->status] ?? 'gray';
                $labels = ['new' => 'New', 'in_progress' => 'In Progress', 'resolved' => 'Resolved'];
            @endphp
            <span class="px-3 py-1 text-sm rounded-full bg-{{ $c }}-100 text-{{ $c }}-800">{{ $labels[$contact->status] ?? $contact->status }}</span>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold mb-1">Email</p>
                <a href="mailto:{{ $contact->email }}" class="text-blue-600 hover:underline">{{ $contact->email }}</a>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold mb-1">Phone</p>
                <p class="text-gray-700">{{ $contact->phone ?: '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold mb-1">Subject</p>
                <p class="text-gray-700">{{ $contact->subject }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold mb-1">IP Address</p>
                <p class="text-gray-700 font-mono text-xs">{{ $contact->ip_address ?? '—' }}</p>
            </div>
        </div>

        <div class="mb-6">
            <p class="text-xs text-gray-400 uppercase font-semibold mb-2">Message</p>
            <div class="bg-gray-50 p-4 rounded-lg text-gray-700 whitespace-pre-line">{{ $contact->message }}</div>
        </div>

        @if($contact->response)
        <div class="mb-6 border-l-4 border-green-500 pl-4">
            <p class="text-xs text-gray-400 uppercase font-semibold mb-2">Your Response (sent)</p>
            <p class="text-gray-700 whitespace-pre-line">{{ $contact->response }}</p>
        </div>
        @endif
    </div>

    @if($contact->status !== 'resolved')
    <div class="bg-white rounded-xl shadow-md p-8">
        <h4 class="text-lg font-bold text-gray-800 mb-4">Send Reply</h4>
        <form method="POST" action="{{ route('admin.contacts.respond', $contact) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Response <span class="text-red-500">*</span></label>
                <textarea name="response" rows="6" required placeholder="Type your response here..."
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 @error('response') border-red-500 @enderror">{{ old('response') }}</textarea>
                @error('response')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex gap-3">
                <button type="submit" class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition">
                    <i class="fas fa-paper-plane mr-2"></i>Send Response
                </button>
                <a href="{{ route('admin.contacts.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition">Back</a>
            </div>
        </form>
    </div>
    @else
    <a href="{{ route('admin.contacts.index') }}" class="inline-block bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition">
        <i class="fas fa-arrow-left mr-2"></i>Back to List
    </a>
    @endif
</div>
@endsection
