@extends('layouts.admin')

@section('title', 'Research Project Details')
@section('page_title', 'Research Project Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('admin.projects.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">
            <i class="fas fa-arrow-left mr-1"></i>Back to Projects
        </a>
        <a href="{{ route('admin.projects.edit', $project) }}" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition text-sm">
            <i class="fas fa-edit mr-2"></i>Edit
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 space-y-4">
        <h2 class="text-xl font-bold text-gray-800">{{ $project->title }}</h2>

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500 font-medium">Principal Investigator</p>
                <p class="text-gray-800">{{ $project->pi_name }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Faculty</p>
                <p class="text-gray-800">{{ $project->faculty }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Funding Source</p>
                <p class="text-gray-800">{{ $project->funding_source }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Budget</p>
                <p class="text-gray-800">PKR {{ number_format($project->budget, 2) }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Start Date</p>
                <p class="text-gray-800">{{ $project->start_date->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">End Date</p>
                <p class="text-gray-800">{{ $project->end_date->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Status</p>
                <p class="text-gray-800 capitalize">{{ $project->status }}</p>
            </div>
        </div>

        @if($project->description)
        <div>
            <p class="text-gray-500 font-medium text-sm">Description</p>
            <p class="text-gray-800 text-sm mt-1">{{ $project->description }}</p>
        </div>
        @endif

        @if($project->file_path)
        <div>
            <p class="text-gray-500 font-medium text-sm">Attached File</p>
            <a href="{{ asset('storage/' . $project->file_path) }}" target="_blank"
               class="text-green-700 hover:underline text-sm">
                <i class="fas fa-file-pdf mr-1"></i>View Document
            </a>
        </div>
        @endif
    </div>
</div>
@endsection