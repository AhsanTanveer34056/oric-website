<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        $logs = $query->paginate(50)->withQueryString();

        $users = \App\Models\User::orderBy('name')->get(['id', 'name']);

        return view('admin.activity.index', compact('logs', 'users'));
    }

    public function destroy(ActivityLog $activityLog)
    {
        $activityLog->delete();
        return back()->with('success', 'Log entry deleted.');
    }

    public function clear()
    {
        ActivityLog::truncate();
        return back()->with('success', 'All activity logs cleared.');
    }
}