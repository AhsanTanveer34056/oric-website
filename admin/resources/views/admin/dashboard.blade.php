@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<!-- Stats Row 1 -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
    @foreach([
        ['label' => 'Publications',      'value' => $stats['total_publications'], 'icon' => 'fa-book',            'bg' => 'bg-blue-100',   'text' => 'text-blue-700'],
        ['label' => 'Events',            'value' => $stats['total_events'],       'icon' => 'fa-calendar-alt',    'bg' => 'bg-green-100',  'text' => 'text-green-700'],
        ['label' => 'Active Projects',   'value' => $stats['active_projects'],    'icon' => 'fa-project-diagram', 'bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
        ['label' => 'Pending Contacts',  'value' => $stats['pending_contacts'],   'icon' => 'fa-envelope',        'bg' => 'bg-amber-100',  'text' => 'text-amber-700'],
    ] as $stat)
    <div class="bg-white rounded-xl shadow-md p-5">
        <div class="flex items-center">
            <div class="w-10 h-10 {{ $stat['bg'] }} rounded-lg flex items-center justify-center">
                <i class="fas {{ $stat['icon'] }} {{ $stat['text'] }}"></i>
            </div>
            <div class="ml-3">
                <p class="text-gray-500 text-xs">{{ $stat['label'] }}</p>
                <p class="text-2xl font-bold">{{ $stat['value'] }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Stats Row 2 -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
    @foreach([
        ['label' => 'Success Stories',  'value' => $stats['success_stories'],        'icon' => 'fa-trophy',      'bg' => 'bg-yellow-100',  'text' => 'text-yellow-700'],
        ['label' => 'Active Funding',   'value' => $stats['active_funding'],          'icon' => 'fa-dollar-sign', 'bg' => 'bg-green-100',   'text' => 'text-green-700'],
        ['label' => 'Subscribers',      'value' => $stats['newsletter_subscribers'],  'icon' => 'fa-bell',        'bg' => 'bg-pink-100',    'text' => 'text-pink-700'],
        ['label' => 'News Items',       'value' => $stats['total_news'],              'icon' => 'fa-newspaper',   'bg' => 'bg-indigo-100',  'text' => 'text-indigo-700'],
    ] as $stat)
    <div class="bg-white rounded-xl shadow-md p-5">
        <div class="flex items-center">
            <div class="w-10 h-10 {{ $stat['bg'] }} rounded-lg flex items-center justify-center">
                <i class="fas {{ $stat['icon'] }} {{ $stat['text'] }}"></i>
            </div>
            <div class="ml-3">
                <p class="text-gray-500 text-xs">{{ $stat['label'] }}</p>
                <p class="text-2xl font-bold">{{ $stat['value'] }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Stats Row 3 — matching public site metrics -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['label' => 'Total Patents',        'value' => $stats['total_patents'],       'icon' => 'fa-certificate',     'bg' => 'bg-blue-100',   'text' => 'text-blue-700'],
        ['label' => 'Granted Patents',      'value' => $stats['granted_patents'],     'icon' => 'fa-award',           'bg' => 'bg-green-100',  'text' => 'text-green-700'],
        ['label' => 'Industry Partners',    'value' => $stats['industry_partners'],   'icon' => 'fa-handshake',       'bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
        ['label' => 'Workshops Conducted',  'value' => $stats['workshops_conducted'], 'icon' => 'fa-chalkboard-teacher', 'bg' => 'bg-amber-100', 'text' => 'text-amber-700'],
    ] as $stat)
    <div class="bg-white rounded-xl shadow-md p-5">
        <div class="flex items-center">
            <div class="w-10 h-10 {{ $stat['bg'] }} rounded-lg flex items-center justify-center">
                <i class="fas {{ $stat['icon'] }} {{ $stat['text'] }}"></i>
            </div>
            <div class="ml-3">
                <p class="text-gray-500 text-xs">{{ $stat['label'] }}</p>
                <p class="text-2xl font-bold">{{ $stat['value'] }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Publications by Year -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-md p-6">
        <h3 class="text-base font-bold text-gray-800 mb-4">Publications by Year</h3>
        <canvas id="pubsChart" height="120"></canvas>
    </div>

    <!-- Projects by Status -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-base font-bold text-gray-800 mb-4">Projects by Status</h3>
        <canvas id="projectsChart" height="200"></canvas>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Events by Type -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-base font-bold text-gray-800 mb-4">Events by Type</h3>
        <canvas id="eventsChart" height="200"></canvas>
    </div>

    <!-- Upcoming Events -->
    <div class="bg-white rounded-xl shadow-md">
        <div class="p-5 border-b flex justify-between items-center">
            <h3 class="text-base font-bold text-gray-800">Upcoming Events</h3>
            <a href="{{ route('admin.events.index') }}" class="text-green-700 text-xs hover:underline">View all</a>
        </div>
        <div class="p-5">
            @if($upcomingEvents->count() > 0)
            <div class="space-y-3">
                @foreach($upcomingEvents as $event)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-sm">{{ Str::limit($event->title, 35) }}</p>
                        <p class="text-xs text-gray-500">{{ $event->event_date->format('M d') }} • {{ $event->venue }}</p>
                    </div>
                    <span class="px-2 py-0.5 bg-green-100 text-green-800 rounded-full text-xs">{{ ucfirst($event->type) }}</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 text-center py-4 text-sm">No upcoming events</p>
            @endif
        </div>
    </div>

    <!-- New Contacts -->
    <div class="bg-white rounded-xl shadow-md">
        <div class="p-5 border-b flex justify-between items-center">
            <h3 class="text-base font-bold text-gray-800">New Contacts</h3>
            <a href="{{ route('admin.contacts.index') }}" class="text-green-700 text-xs hover:underline">View all</a>
        </div>
        <div class="p-5">
            @if($newContacts->count() > 0)
            <div class="space-y-3">
                @foreach($newContacts as $contact)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-sm">{{ $contact->name }}</p>
                        <p class="text-xs text-gray-500">{{ Str::limit($contact->subject, 30) }}</p>
                    </div>
                    <a href="{{ route('admin.contacts.show', $contact) }}" class="text-green-700 hover:text-green-800 text-xs">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 text-center py-4 text-sm">No new submissions</p>
            @endif
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="bg-white rounded-xl shadow-md">
    <div class="p-5 border-b">
        <h3 class="text-base font-bold text-gray-800">Recent Activity</h3>
    </div>
    <div class="p-5">
        @if($recentActivities->count() > 0)
        <div class="space-y-3">
            @foreach($recentActivities as $activity)
            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                <div class="w-8 h-8 bg-green-700 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                    {{ strtoupper(substr($activity->user ? $activity->user->name : 'S', 0, 1)) }}
                </div>
                <div class="ml-3 flex-1 min-w-0">
                    <p class="font-medium text-sm">{{ $activity->user ? $activity->user->name : 'System' }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ $activity->action }} — {{ $activity->details }}</p>
                </div>
                <span class="text-xs text-gray-400 flex-shrink-0 ml-2">{{ $activity->created_at->diffForHumans() }}</span>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-4 text-sm">No recent activity</p>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
// Publications by Year
const pubsCtx = document.getElementById('pubsChart');
new Chart(pubsCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($pubsByYear->keys()) !!},
        datasets: [{
            label: 'Publications',
            data: {!! json_encode($pubsByYear->values()) !!},
            backgroundColor: 'rgba(21, 128, 61, 0.7)',
            borderColor: 'rgba(21, 128, 61, 1)',
            borderWidth: 1,
            borderRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});

// Projects by Status
const projCtx = document.getElementById('projectsChart');
const projData = {!! json_encode($projectsByStatus) !!};
new Chart(projCtx, {
    type: 'doughnut',
    data: {
        labels: Object.keys(projData).map(s => s.charAt(0).toUpperCase() + s.slice(1)),
        datasets: [{
            data: Object.values(projData),
            backgroundColor: ['#15803d', '#3b82f6', '#f59e0b'],
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

// Events by Type
const eventsCtx = document.getElementById('eventsChart');
const eventsData = {!! json_encode($eventsByType) !!};
new Chart(eventsCtx, {
    type: 'pie',
    data: {
        labels: Object.keys(eventsData).map(s => s.charAt(0).toUpperCase() + s.slice(1)),
        datasets: [{
            data: Object.values(eventsData),
            backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#ef4444'],
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
}); // end DOMContentLoaded
</script>
@endsection
