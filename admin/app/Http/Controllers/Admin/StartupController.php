<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Startup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StartupController extends Controller
{
    public function index()
    {
        $startups = Startup::orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.startups.index', compact('startups'));
    }

    public function create()
    {
        return view('admin.startups.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'founder'       => 'required|string|max:255',
            'focus'         => 'required|string|max:255',
            'status'        => 'required|in:Incubated,Graduated,Alumni',
            'funding_stage' => 'required|in:Pre-seed,Seed,Series A,Series B,Bootstrapped',
            'description'   => 'nullable|string',
            'website'       => 'nullable|url',
            'image'         => 'nullable|image|max:2048',
            'is_active'     => 'nullable|boolean',
            'sort_order'    => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('startups', 'public');
        } else {
            unset($data['image']);
        }

        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Startup::create($data);

        return redirect()->route('admin.startups.index')->with('success', 'Startup added successfully.');
    }

    public function edit(Startup $startup)
    {
        return view('admin.startups.edit', compact('startup'));
    }

    public function update(Request $request, Startup $startup)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'founder'       => 'required|string|max:255',
            'focus'         => 'required|string|max:255',
            'status'        => 'required|in:Incubated,Graduated,Alumni',
            'funding_stage' => 'required|in:Pre-seed,Seed,Series A,Series B,Bootstrapped',
            'description'   => 'nullable|string',
            'website'       => 'nullable|url',
            'image'         => 'nullable|image|max:2048',
            'is_active'     => 'nullable|boolean',
            'sort_order'    => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            if ($startup->image) {
                Storage::disk('public')->delete($startup->image);
            }
            $data['image'] = $request->file('image')->store('startups', 'public');
        } else {
            unset($data['image']);
        }

        $data['is_active']  = $request->boolean('is_active', $startup->is_active);
        $data['sort_order'] = $data['sort_order'] ?? $startup->sort_order;

        $startup->update($data);

        return redirect()->route('admin.startups.index')->with('success', 'Startup updated successfully.');
    }

    public function destroy(Startup $startup)
    {
        if ($startup->image) {
            Storage::disk('public')->delete($startup->image);
        }
        $startup->delete();
        return back()->with('success', 'Startup deleted.');
    }
}