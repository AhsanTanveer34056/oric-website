<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResearchProject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResearchProjectController extends Controller
{
    public function index()
    {
        $projects = ResearchProject::latest()->paginate(20);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'pi_name' => 'required|string|max:255',
            'faculty' => 'required|string|max:255',
            'funding_source' => 'required|string|max:255',
            'budget' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
            'status' => 'required|in:active,completed,pending',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('projects', 'public');
        }

        unset($validated['file']);
        ResearchProject::create($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Research project created successfully.');
    }

    public function show(ResearchProject $project)
    {
        return view('admin.projects.show', compact('project'));
    }

    public function edit(ResearchProject $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, ResearchProject $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'pi_name' => 'required|string|max:255',
            'faculty' => 'required|string|max:255',
            'funding_source' => 'required|string|max:255',
            'budget' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
            'status' => 'required|in:active,completed,pending',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        if ($request->hasFile('file')) {
            if ($project->file_path) {
                Storage::disk('public')->delete($project->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('projects', 'public');
        }

        unset($validated['file']);
        $project->update($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Research project updated successfully.');
    }

    public function destroy(ResearchProject $project)
    {
        if ($project->file_path) {
            Storage::disk('public')->delete($project->file_path);
        }
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Research project deleted successfully.');
    }
}
