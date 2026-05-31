<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuccessStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuccessStoryController extends Controller
{
    public function index()
    {
        $stories = SuccessStory::latest()->paginate(20);
        return view('admin.success_stories.index', compact('stories'));
    }

    public function create()
    {
        return view('admin.success_stories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'researcher_name' => 'required|string|max:255',
            'faculty' => 'required|string|max:255',
            'patent_status' => 'nullable|string|max:100',
            'status' => 'required|in:published,draft',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('success-stories', 'public');
        }

        SuccessStory::create($validated);

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Success story created successfully.');
    }

    public function edit(SuccessStory $successStory)
    {
        return view('admin.success_stories.edit', compact('successStory'));
    }

    public function update(Request $request, SuccessStory $successStory)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'researcher_name' => 'required|string|max:255',
            'faculty' => 'required|string|max:255',
            'patent_status' => 'nullable|string|max:100',
            'status' => 'required|in:published,draft',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($successStory->image) {
                Storage::disk('public')->delete($successStory->image);
            }
            $validated['image'] = $request->file('image')->store('success-stories', 'public');
        }

        $successStory->update($validated);

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Success story updated successfully.');
    }

    public function destroy(SuccessStory $successStory)
    {
        if ($successStory->image) {
            Storage::disk('public')->delete($successStory->image);
        }
        $successStory->delete();

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Success story deleted successfully.');
    }
}
