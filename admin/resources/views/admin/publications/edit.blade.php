@extends('layouts.admin')

@section('title', 'Edit Publication')
@section('page_title', 'Edit Publication')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-md p-8">
        <form method="POST" action="{{ route('admin.publications.update', $publication) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $publication->title) }}" required
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 @error('title') border-red-500 @enderror">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Authors <span class="text-red-500">*</span></label>
                <input type="text" name="authors" value="{{ old('authors', $publication->authors) }}" required
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Journal / Conference</label>
                    <input type="text" name="journal" value="{{ old('journal', $publication->journal) }}"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Year <span class="text-red-500">*</span></label>
                    <input type="number" name="year" value="{{ old('year', $publication->year) }}" min="1900" max="{{ date('Y') + 1 }}" required
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">DOI</label>
                    <input type="text" name="doi" value="{{ old('doi', $publication->doi) }}"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <input type="text" name="category" value="{{ old('category', $publication->category) }}"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">External Link <span class="text-gray-400 text-xs font-normal">(optional — direct URL to view paper online)</span></label>
                <input type="url" name="external_link" value="{{ old('external_link', $publication->external_link) }}" placeholder="https://www.sciencedirect.com/science/article/..."
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 @error('external_link') border-red-500 @enderror">
                @error('external_link')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                <p class="text-gray-400 text-xs mt-1">This shows as the "View Paper" button on the public site. If empty, the DOI link is used instead.</p>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Abstract</label>
                <textarea name="abstract" rows="4"
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('abstract', $publication->abstract) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Citations</label>
                    <input type="number" name="citations" value="{{ old('citations', $publication->citations) }}" min="0"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                        @foreach(['published', 'pending', 'rejected'] as $s)
                        <option value="{{ $s }}" {{ old('status', $publication->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">PDF / Document</label>
                @if($publication->file_path)
                <div class="flex items-center gap-3 mb-2 p-3 bg-gray-50 rounded-lg">
                    <i class="fas fa-file-pdf text-red-500"></i>
                    <a href="{{ Storage::url($publication->file_path) }}" target="_blank" class="text-blue-600 hover:underline text-sm">Current file</a>
                    <span class="text-gray-400 text-xs">(upload new to replace)</span>
                </div>
                @endif
                <input type="file" name="file" accept=".pdf,.doc,.docx"
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                @error('file')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition">
                    <i class="fas fa-save mr-2"></i>Update Publication
                </button>
                <a href="{{ route('admin.publications.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
