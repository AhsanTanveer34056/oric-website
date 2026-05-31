@extends('layouts.admin')

@section('title', 'Edit Startup')
@section('page_title', 'Edit Startup')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.startups.index') }}" class="text-green-700 hover:underline text-sm mb-4 inline-flex items-center gap-1">
        <i class="fas fa-arrow-left text-xs"></i>Back to Startups
    </a>

    <div class="bg-white rounded-xl shadow-md p-6 mt-3">
        <form method="POST" action="{{ route('admin.startups.update', $startup) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Startup Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $startup->name) }}" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none @error('name') border-red-400 @enderror">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Founder <span class="text-red-500">*</span></label>
                    <input type="text" name="founder" value="{{ old('founder', $startup->founder) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Focus Area <span class="text-red-500">*</span></label>
                    <input type="text" name="focus" value="{{ old('focus', $startup->focus) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                        @foreach(['Incubated', 'Graduated', 'Alumni'] as $s)
                        <option value="{{ $s }}" {{ old('status', $startup->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Funding Stage <span class="text-red-500">*</span></label>
                    <select name="funding_stage" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                        @foreach(['Pre-seed', 'Seed', 'Series A', 'Series B', 'Bootstrapped'] as $f)
                        <option value="{{ $f }}" {{ old('funding_stage', $startup->funding_stage) === $f ? 'selected' : '' }}>{{ $f }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">{{ old('description', $startup->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Website URL</label>
                    <input type="url" name="website" value="{{ old('website', $startup->website) }}" placeholder="https://..."
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Replace Logo / Image</label>
                    @if($startup->image)
                    <p class="text-xs text-gray-500 mb-1">Current: <img src="{{ Storage::url($startup->image) }}" class="inline h-8 rounded"></p>
                    @endif
                    <input type="file" name="image" accept="image/*"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
            </div>

            <div class="flex items-center gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $startup->sort_order) }}" min="0"
                           class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
                <div class="flex items-center gap-2 mt-5">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $startup->is_active) ? 'checked' : '' }} class="rounded">
                    <label for="is_active" class="text-sm font-semibold text-gray-700">Active (visible on website)</label>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-green-700 text-white px-6 py-2.5 rounded-lg hover:bg-green-600 transition font-medium text-sm">
                    <i class="fas fa-save mr-2"></i>Update Startup
                </button>
                <a href="{{ route('admin.startups.index') }}" class="border border-gray-300 text-gray-600 px-6 py-2.5 rounded-lg hover:bg-gray-50 transition text-sm">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection