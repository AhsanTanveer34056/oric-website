<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsAnnouncement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsAnnouncementController extends Controller
{
    public function index()
    {
        $news = NewsAnnouncement::latest()->paginate(20);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'type'         => 'required|in:news,announcement,event',
            'featured'     => 'nullable|boolean',
            'publish_date' => 'required|date',
            'deadline'     => 'nullable|date|after_or_equal:publish_date',
            'status'       => 'required|in:published,draft',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['featured'] = $request->boolean('featured');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        NewsAnnouncement::create($validated);

        return redirect()->route('admin.news.index')
            ->with('success', 'News/Announcement created successfully.');
    }

    public function edit(NewsAnnouncement $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, NewsAnnouncement $news)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'type'         => 'required|in:news,announcement,event',
            'featured'     => 'nullable|boolean',
            'publish_date' => 'required|date',
            'deadline'     => 'nullable|date|after_or_equal:publish_date',
            'status'       => 'required|in:published,draft',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['featured'] = $request->boolean('featured');

        if ($request->hasFile('image')) {
            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($validated);

        return redirect()->route('admin.news.index')
            ->with('success', 'News/Announcement updated successfully.');
    }

    public function destroy(NewsAnnouncement $news)
    {
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }
        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'News/Announcement deleted successfully.');
    }
}
