<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.downloads.index', compact('downloads'));
    }

    public function create()
    {
        return view('admin.downloads.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'category'      => 'required|string|max:100',
            'description'   => 'nullable|string',
            'file_path'     => 'nullable|file|max:20480',
            'external_link' => 'nullable|url',
            'status'        => 'required|in:published,draft',
            'sort_order'    => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $data['file_path']  = $file->store('downloads', 'public');
            $data['file_type']  = $file->getClientOriginalExtension();
            $data['file_size']  = $file->getSize();
        } else {
            unset($data['file_path']);
        }

        $data['sort_order'] = $data['sort_order'] ?? 0;

        Download::create($data);

        return redirect()->route('admin.downloads.index')->with('success', 'Download added successfully.');
    }

    public function edit(Download $download)
    {
        return view('admin.downloads.edit', compact('download'));
    }

    public function update(Request $request, Download $download)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'category'      => 'required|string|max:100',
            'description'   => 'nullable|string',
            'file_path'     => 'nullable|file|max:20480',
            'external_link' => 'nullable|url',
            'status'        => 'required|in:published,draft',
            'sort_order'    => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('file_path')) {
            if ($download->file_path) {
                Storage::disk('public')->delete($download->file_path);
            }
            $file = $request->file('file_path');
            $data['file_path']  = $file->store('downloads', 'public');
            $data['file_type']  = $file->getClientOriginalExtension();
            $data['file_size']  = $file->getSize();
        } else {
            unset($data['file_path']);
        }

        $data['sort_order'] = $data['sort_order'] ?? $download->sort_order;

        $download->update($data);

        return redirect()->route('admin.downloads.index')->with('success', 'Download updated successfully.');
    }

    public function destroy(Download $download)
    {
        if ($download->file_path) {
            Storage::disk('public')->delete($download->file_path);
        }
        $download->delete();
        return back()->with('success', 'Download deleted.');
    }
}