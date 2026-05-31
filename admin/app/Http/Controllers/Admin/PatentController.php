<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patent;
use Illuminate\Http\Request;

class PatentController extends Controller
{
    public function index()
    {
        $patents = Patent::latest()->paginate(20);
        return view('admin.patents.index', compact('patents'));
    }

    public function create()
    {
        return view('admin.patents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:500',
            'inventors'      => 'required|string|max:500',
            'patent_no'      => 'nullable|string|max:100',
            'filing_date'    => 'required|date',
            'patent_status'  => 'required|in:Filed,Published,Under Examination,Granted,Commercialized',
            'technology'     => 'required|string|max:255',
            'country'        => 'required|string|max:100',
        ]);

        Patent::create($validated);

        return redirect()->route('admin.patents.index')
            ->with('success', 'Patent record created successfully.');
    }

    public function edit(Patent $patent)
    {
        return view('admin.patents.edit', compact('patent'));
    }

    public function update(Request $request, Patent $patent)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:500',
            'inventors'      => 'required|string|max:500',
            'patent_no'      => 'nullable|string|max:100',
            'filing_date'    => 'required|date',
            'patent_status'  => 'required|in:Filed,Published,Under Examination,Granted,Commercialized',
            'technology'     => 'required|string|max:255',
            'country'        => 'required|string|max:100',
        ]);

        $patent->update($validated);

        return redirect()->route('admin.patents.index')
            ->with('success', 'Patent record updated successfully.');
    }

    public function destroy(Patent $patent)
    {
        $patent->delete();

        return redirect()->route('admin.patents.index')
            ->with('success', 'Patent record deleted successfully.');
    }
}