<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResearchCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResearchCenterController extends Controller
{
    public function index()
    {
        $centers = ResearchCenter::orderBy('sort_order')->orderBy('name')->paginate(20);
        return view('admin.research_centers.index', compact('centers'));
    }

    public function create()
    {
        return view('admin.research_centers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'short_name'       => 'nullable|string|max:50',
            'director'         => 'nullable|string|max:255',
            'faculty'          => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'focus_areas'      => 'nullable|string|max:500',
            'established_year' => 'nullable|digits:4',
            'website'          => 'nullable|url',
            'email'            => 'nullable|email',
            'phone'            => 'nullable|string|max:30',
            'image'            => 'nullable|image|max:2048',
            'is_active'        => 'nullable|boolean',
            'sort_order'       => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('research_centers', 'public');
        } else {
            unset($data['image']);
        }

        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        ResearchCenter::create($data);

        return redirect()->route('admin.research-centers.index')->with('success', 'Research Center added successfully.');
    }

    public function edit(ResearchCenter $researchCenter)
    {
        return view('admin.research_centers.edit', ['center' => $researchCenter]);
    }

    public function update(Request $request, ResearchCenter $researchCenter)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'short_name'       => 'nullable|string|max:50',
            'director'         => 'nullable|string|max:255',
            'faculty'          => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'focus_areas'      => 'nullable|string|max:500',
            'established_year' => 'nullable|digits:4',
            'website'          => 'nullable|url',
            'email'            => 'nullable|email',
            'phone'            => 'nullable|string|max:30',
            'image'            => 'nullable|image|max:2048',
            'is_active'        => 'nullable|boolean',
            'sort_order'       => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            if ($researchCenter->image) {
                Storage::disk('public')->delete($researchCenter->image);
            }
            $data['image'] = $request->file('image')->store('research_centers', 'public');
        } else {
            unset($data['image']);
        }

        $data['is_active']  = $request->boolean('is_active', $researchCenter->is_active);
        $data['sort_order'] = $data['sort_order'] ?? $researchCenter->sort_order;

        $researchCenter->update($data);

        return redirect()->route('admin.research-centers.index')->with('success', 'Research Center updated successfully.');
    }

    public function destroy(ResearchCenter $researchCenter)
    {
        if ($researchCenter->image) {
            Storage::disk('public')->delete($researchCenter->image);
        }
        $researchCenter->delete();
        return back()->with('success', 'Research Center deleted.');
    }
}