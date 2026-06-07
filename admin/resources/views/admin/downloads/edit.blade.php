@extends('layouts.admin')

@section('title', 'Edit Download')
@section('page_title', 'Edit Download')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.downloads.index') }}" class="text-green-700 hover:underline text-sm mb-4 inline-flex items-center gap-1">
        <i class="fas fa-arrow-left text-xs"></i>Back to Downloads
    </a>

    <div class="bg-white rounded-xl shadow-md p-6 mt-3">
        <form method="POST" action="{{ route('admin.downloads.update', $download) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $download->title) }}" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none @error('title') border-red-400 @enderror">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                    <select name="category" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                        @foreach(['Forms & Templates', 'Research Proposal Forms', 'Financial & Budget Forms', 'Researcher CV & Team Forms', 'Reports', 'Brochures', 'Guidelines', 'Presentations', 'General'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $download->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                        <option value="published" {{ old('status', $download->status) === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ old('status', $download->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">{{ old('description', $download->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Replace File</label>
                    @if($download->file_path)
                    <p class="text-xs text-gray-500 mb-1">
                        Current: <a href="{{ Storage::url($download->file_path) }}" target="_blank" class="text-blue-600 hover:underline">{{ strtoupper($download->file_type) }} ({{ $download->file_size_formatted }})</a>
                    </p>
                    @endif
                    <input type="file" name="file_path"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                    @error('file_path')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">External Link</label>
                    <input type="url" name="external_link" value="{{ old('external_link', $download->external_link) }}"
                           placeholder="https://..."
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                    @error('external_link')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $download->sort_order) }}" min="0"
                       class="w-32 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-green-700 text-white px-6 py-2.5 rounded-lg hover:bg-green-600 transition font-medium text-sm">
                    <i class="fas fa-save mr-2"></i>Update Download
                </button>
                <a href="{{ route('admin.downloads.index') }}" class="border border-gray-300 text-gray-600 px-6 py-2.5 rounded-lg hover:bg-gray-50 transition text-sm">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection