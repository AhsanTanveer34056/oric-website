@extends('layouts.admin')

@section('title', 'Edit Policy')
@section('page_title', 'Edit Policy')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.policies.index') }}" class="text-green-700 hover:underline text-sm mb-4 inline-flex items-center gap-1">
        <i class="fas fa-arrow-left text-xs"></i>Back to Policies
    </a>

    <div class="bg-white rounded-xl shadow-md p-6 mt-3">
        <form method="POST" action="{{ route('admin.policies.update', $policy) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $policy->title) }}" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none @error('title') border-red-400 @enderror">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                    <select name="category" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                        @foreach(['Research Policy', 'IP Policy', 'Ethics Policy', 'Funding Policy', 'General'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $policy->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                        <option value="published" {{ old('status', $policy->status) === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ old('status', $policy->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">{{ old('description', $policy->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Upload New File (PDF/DOC)</label>
                    @if($policy->file_path)
                    <p class="text-xs text-gray-500 mb-1">Current: <a href="{{ Storage::url($policy->file_path) }}" target="_blank" class="text-blue-600 hover:underline">View File</a></p>
                    @endif
                    <input type="file" name="file_path" accept=".pdf,.doc,.docx"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                    @error('file_path')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">External Link</label>
                    <input type="url" name="external_link" value="{{ old('external_link', $policy->external_link) }}"
                           placeholder="https://..."
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                    @error('external_link')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Effective Date</label>
                    <input type="date" name="effective_date" value="{{ old('effective_date', $policy->effective_date?->format('Y-m-d')) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $policy->sort_order) }}" min="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-green-700 text-white px-6 py-2.5 rounded-lg hover:bg-green-600 transition font-medium text-sm">
                    <i class="fas fa-save mr-2"></i>Update Policy
                </button>
                <a href="{{ route('admin.policies.index') }}" class="border border-gray-300 text-gray-600 px-6 py-2.5 rounded-lg hover:bg-gray-50 transition text-sm">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection