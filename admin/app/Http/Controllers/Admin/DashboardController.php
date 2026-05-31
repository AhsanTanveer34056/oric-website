<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\Event;
use App\Models\ResearchProject;
use App\Models\ContactSubmission;
use App\Models\ActivityLog;
use App\Models\SuccessStory;
use App\Models\FundingOpportunity;
use App\Models\NewsAnnouncement;
use App\Models\NewsletterSubscriber;
use App\Models\Patent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // One round-trip for all dashboard counts
        $row = DB::selectOne("SELECT
            (SELECT COUNT(*) FROM publications)                                               AS total_publications,
            (SELECT COUNT(*) FROM events)                                                     AS total_events,
            (SELECT COUNT(*) FROM research_projects WHERE status = 'active')                  AS active_projects,
            (SELECT COUNT(*) FROM contact_submissions WHERE status = 'new')                   AS pending_contacts,
            (SELECT COUNT(*) FROM success_stories WHERE status = 'published')                 AS success_stories,
            (SELECT COUNT(*) FROM funding_opportunities WHERE status = 'active')              AS active_funding,
            (SELECT COUNT(*) FROM newsletter_subscribers WHERE status = 'active')             AS newsletter_subscribers,
            (SELECT COUNT(*) FROM news_announcements WHERE status = 'published')              AS total_news,
            (SELECT COUNT(*) FROM patents)                                                    AS total_patents,
            (SELECT COUNT(*) FROM patents WHERE patent_status = 'Granted')                   AS granted_patents,
            (SELECT COUNT(*) FROM research_projects WHERE funding_source LIKE '%Industry%')   AS industry_partners,
            (SELECT COUNT(*) FROM events WHERE type = 'workshop')                            AS workshops_conducted
        ");
        $stats = (array) $row;

        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        $upcomingEvents = Event::upcoming()
            ->take(5)
            ->get();

        $newContacts = ContactSubmission::new()
            ->take(5)
            ->get();

        // Publications per year for chart (last 6 years)
        $pubsByYear = Publication::select(
            DB::raw('year, COUNT(*) as count')
        )
            ->where('year', '>=', date('Y') - 5)
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('count', 'year');

        // Projects by status for pie chart
        $projectsByStatus = ResearchProject::select(
            DB::raw('status, COUNT(*) as count')
        )
            ->groupBy('status')
            ->pluck('count', 'status');

        // Events by type for bar chart
        $eventsByType = Event::select(
            DB::raw('type, COUNT(*) as count')
        )
            ->groupBy('type')
            ->pluck('count', 'type');

        return view('admin.dashboard', compact(
            'stats', 'recentActivities', 'upcomingEvents', 'newContacts',
            'pubsByYear', 'projectsByStatus', 'eventsByType'
        ));
    }
}
