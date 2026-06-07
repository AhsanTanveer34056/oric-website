<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::latest()->paginate(20);
        return view('admin.publications.index', compact('publications'));
    }

    public function create()
    {
        return view('admin.publications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'authors' => 'required|string',
            'abstract' => 'nullable|string',
            'journal' => 'nullable|string|max:255',
            'doi' => 'nullable|string|max:255',
            'external_link' => 'nullable|url|max:500',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'category' => 'nullable|string|max:100',
            'citations' => 'nullable|integer|min:0',
            'status' => 'required|in:published,pending,rejected',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('publications', 'public');
        }

        unset($validated['file']);
        Publication::create($validated);

        return redirect()->route('admin.publications.index')
            ->with('success', 'Publication created successfully.');
    }

    public function edit(Publication $publication)
    {
        return view('admin.publications.edit', compact('publication'));
    }

    public function update(Request $request, Publication $publication)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'authors' => 'required|string',
            'abstract' => 'nullable|string',
            'journal' => 'nullable|string|max:255',
            'doi' => 'nullable|string|max:255',
            'external_link' => 'nullable|url|max:500',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'category' => 'nullable|string|max:100',
            'citations' => 'nullable|integer|min:0',
            'status' => 'required|in:published,pending,rejected',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        if ($request->hasFile('file')) {
            if ($publication->file_path) {
                Storage::disk('public')->delete($publication->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('publications', 'public');
        }

        unset($validated['file']);
        $publication->update($validated);

        return redirect()->route('admin.publications.index')
            ->with('success', 'Publication updated successfully.');
    }

    public function destroy(Publication $publication)
    {
        if ($publication->file_path) {
            Storage::disk('public')->delete($publication->file_path);
        }
        $publication->delete();

        return redirect()->route('admin.publications.index')
            ->with('success', 'Publication deleted successfully.');
    }
}
