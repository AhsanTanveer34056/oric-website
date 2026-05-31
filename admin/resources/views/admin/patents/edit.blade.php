@extends('layouts.admin')

@section('title', 'Edit Patent')
@section('page_title', 'Edit Patent Record')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-md p-8">
        <form method="POST" action="{{ route('admin.patents.update', $patent) }}">
            @csrf @method('PUT')

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Patent Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $patent->title) }}" required
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 @error('title') border-red-500 @enderror">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Inventors <span class="text-red-500">*</span></label>
                <input type="text" name="inventors" value="{{ old('inventors', $patent->inventors) }}" required
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 @error('inventors') border-red-500 @enderror">
                @error('inventors')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Patent Number</label>
                    <input type="text" name="patent_no" value="{{ old('patent_no', $patent->patent_no) }}"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Filing Date <span class="text-red-500">*</span></label>
                    <input type="date" name="filing_date" value="{{ old('filing_date', $patent->filing_date->format('Y-m-d')) }}" required
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Technology Area <span class="text-red-500">*</span></label>
                    <input type="text" name="technology" value="{{ old('technology', $patent->technology) }}" required
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Country <span class="text-red-500">*</span></label>
                    <input type="text" name="country" value="{{ old('country', $patent->country) }}" required
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Patent Status <span class="text-red-500">*</span></label>
                <select name="patent_status" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    @foreach(['Filed', 'Published', 'Under Examination', 'Granted', 'Commercialized'] as $s)
                    <option value="{{ $s }}" {{ old('patent_status', $patent->patent_status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition">
                    <i class="fas fa-save mr-2"></i>Update Patent
                </button>
                <a href="{{ route('admin.patents.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection