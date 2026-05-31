<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::orderBy('group')->orderBy('id')->get()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $input = $request->except(['_token', '_method']);

        foreach ($input as $key => $value) {
            SiteSetting::where('key', $key)->update(['value' => $value ?? '']);
        }

        return back()->with('success', 'Settings saved successfully.');
    }
}