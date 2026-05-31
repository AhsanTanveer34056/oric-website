<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FundingOpportunity;
use Illuminate\Http\Request;

class FundingOpportunityController extends Controller
{
    public function index()
    {
        $opportunities = FundingOpportunity::latest()->paginate(20);
        return view('admin.funding.index', compact('opportunities'));
    }

    public function create()
    {
        return view('admin.funding.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'deadline' => 'required|date',
            'description' => 'required|string',
            'application_link' => 'nullable|url|max:500',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,closed,upcoming',
        ]);

        FundingOpportunity::create($validated);

        return redirect()->route('admin.funding.index')
            ->with('success', 'Funding opportunity created successfully.');
    }

    public function edit(FundingOpportunity $funding)
    {
        return view('admin.funding.edit', compact('funding'));
    }

    public function update(Request $request, FundingOpportunity $funding)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'deadline' => 'required|date',
            'description' => 'required|string',
            'application_link' => 'nullable|url|max:500',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,closed,upcoming',
        ]);

        $funding->update($validated);

        return redirect()->route('admin.funding.index')
            ->with('success', 'Funding opportunity updated successfully.');
    }

    public function destroy(FundingOpportunity $funding)
    {
        $funding->delete();

        return redirect()->route('admin.funding.index')
            ->with('success', 'Funding opportunity deleted successfully.');
    }
}
