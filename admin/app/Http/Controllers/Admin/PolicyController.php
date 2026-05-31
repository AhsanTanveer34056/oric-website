<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Policy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PolicyController extends Controller
{
    public function index()
    {
        $policies = Policy::orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.policies.index', compact('policies'));
    }

    public function create()
    {
        return view('admin.policies.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'category'       => 'required|string|max:100',
            'description'    => 'nullable|string',
            'file_path'      => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'external_link'  => 'nullable|url',
            'status'         => 'required|in:published,draft',
            'effective_date' => 'nullable|date',
            'sort_order'     => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')->store('policies', 'public');
        } else {
            unset($data['file_path']);
        }

        $data['sort_order'] = $data['sort_order'] ?? 0;

        Policy::create($data);

        return redirect()->route('admin.policies.index')->with('success', 'Policy added successfully.');
    }

    public function edit(Policy $policy)
    {
        return view('admin.policies.edit', compact('policy'));
    }

    public function update(Request $request, Policy $policy)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'category'       => 'required|string|max:100',
            'description'    => 'nullable|string',
            'file_path'      => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'external_link'  => 'nullable|url',
            'status'         => 'required|in:published,draft',
            'effective_date' => 'nullable|date',
            'sort_order'     => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('file_path')) {
            if ($policy->file_path) {
                Storage::disk('public')->delete($policy->file_path);
            }
            $data['file_path'] = $request->file('file_path')->store('policies', 'public');
        } else {
            unset($data['file_path']);
        }

        $data['sort_order'] = $data['sort_order'] ?? $policy->sort_order;

        $policy->update($data);

        return redirect()->route('admin.policies.index')->with('success', 'Policy updated successfully.');
    }

    public function destroy(Policy $policy)
    {
        if ($policy->file_path) {
            Storage::disk('public')->delete($policy->file_path);
        }
        $policy->delete();
        return back()->with('success', 'Policy deleted.');
    }
}