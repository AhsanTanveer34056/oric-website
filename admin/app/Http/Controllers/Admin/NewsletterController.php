<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function index()
    {
        $subscribers = NewsletterSubscriber::latest()->paginate(30);
        $totalActive = NewsletterSubscriber::active()->count();
        return view('admin.newsletter.index', compact('subscribers', 'totalActive'));
    }

    public function destroy(NewsletterSubscriber $subscriber)
    {
        $subscriber->delete();
        return redirect()->route('admin.newsletter.index')
            ->with('success', 'Subscriber removed successfully.');
    }

    public function toggleStatus(NewsletterSubscriber $subscriber)
    {
        $subscriber->update([
            'status' => $subscriber->status === 'active' ? 'unsubscribed' : 'active',
        ]);
        return redirect()->route('admin.newsletter.index')
            ->with('success', 'Subscriber status updated.');
    }

    public function export()
    {
        $subscribers = NewsletterSubscriber::active()->get(['email', 'name', 'created_at']);

        $csv = "Email,Name,Subscribed Date\n";
        foreach ($subscribers as $sub) {
            $csv .= "\"{$sub->email}\",\"{$sub->name}\",\"{$sub->created_at}\"\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="subscribers_' . date('Y-m-d') . '.csv"',
        ]);
    }
}
