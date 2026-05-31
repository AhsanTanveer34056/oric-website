@extends('layouts.admin')

@section('title', 'Edit Research Center')
@section('page_title', 'Edit Research Center')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.research-centers.index') }}" class="text-green-700 hover:underline text-sm mb-4 inline-flex items-center gap-1">
        <i class="fas fa-arrow-left text-xs"></i>Back to Research Centers
    </a>

    <div class="bg-white rounded-xl shadow-md p-6 mt-3">
        <form method="POST" action="{{ route('admin.research-centers.update', $center) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Center Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $center->name) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none @error('name') border-red-400 @enderror">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Short Name / Abbreviation</label>
                    <input type="text" name="short_name" value="{{ old('short_name', $center->short_name) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Director</label>
                    <input type="text" name="director" value="{{ old('director', $center->director) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Faculty / Department</label>
                    <input type="text" name="faculty" value="{{ old('faculty', $center->faculty) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">{{ old('description', $center->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Focus Areas</label>
                <input type="text" name="focus_areas" value="{{ old('focus_areas', $center->focus_areas) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Established Year</label>
                    <input type="text" name="established_year" value="{{ old('established_year', $center->established_year) }}" maxlength="4"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $center->email) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $center->phone) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Website URL</label>
                    <input type="url" name="website" value="{{ old('website', $center->website) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Replace Image</label>
                    @if($center->image)
                    <p class="text-xs text-gray-500 mb-1">Current: <img src="{{ Storage::url($center->image) }}" class="inline h-8 rounded"></p>
                    @endif
                    <input type="file" name="image" accept="image/*"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
            </div>

            <div class="flex items-center gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $center->sort_order) }}" min="0"
                           class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>
                <div class="flex items-center gap-2 mt-5">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $center->is_active) ? 'checked' : '' }} class="rounded">
                    <label for="is_active" class="text-sm font-semibold text-gray-700">Active (visible on website)</label>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-green-700 text-white px-6 py-2.5 rounded-lg hover:bg-green-600 transition font-medium text-sm">
                    <i class="fas fa-save mr-2"></i>Update Center
                </button>
                <a href="{{ route('admin.research-centers.index') }}" class="border border-gray-300 text-gray-600 px-6 py-2.5 rounded-lg hover:bg-gray-50 transition text-sm">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection