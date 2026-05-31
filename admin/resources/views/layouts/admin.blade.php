<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - UAF ORIC Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside class="w-60 bg-white shadow-lg flex flex-col flex-shrink-0">
            <div class="p-5 border-b">
                <h1 class="text-lg font-bold text-green-700">UAF ORIC Admin</h1>
                <p class="text-xs text-gray-400 mt-0.5">Management Panel</p>
            </div>

            <nav class="flex-1 overflow-y-auto py-2">

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.dashboard') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-tachometer-alt w-4 text-center"></i>
                    Dashboard
                </a>

                <p class="px-4 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Content</p>

                <a href="{{ route('admin.publications.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.publications.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-book w-4 text-center"></i>
                    Publications
                </a>

                <a href="{{ route('admin.news.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.news.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-newspaper w-4 text-center"></i>
                    News & Announcements
                </a>

                <a href="{{ route('admin.success-stories.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.success-stories.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-trophy w-4 text-center"></i>
                    Success Stories
                </a>

                <a href="{{ route('admin.policies.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.policies.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-file-alt w-4 text-center"></i>
                    Policies
                </a>

                <a href="{{ route('admin.downloads.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.downloads.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-download w-4 text-center"></i>
                    Downloads
                </a>

                <a href="{{ route('admin.team-members.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.team-members.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-users w-4 text-center"></i>
                    Team Members
                </a>

                <p class="px-4 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Research</p>

                <a href="{{ route('admin.projects.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.projects.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-project-diagram w-4 text-center"></i>
                    Research Projects
                </a>

                <a href="{{ route('admin.funding.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.funding.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-dollar-sign w-4 text-center"></i>
                    Funding Opportunities
                </a>

                <a href="{{ route('admin.patents.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.patents.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-certificate w-4 text-center"></i>
                    Patents & IP
                </a>

                <a href="{{ route('admin.startups.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.startups.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-rocket w-4 text-center"></i>
                    Startups
                </a>

                <a href="{{ route('admin.research-centers.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.research-centers.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-flask w-4 text-center"></i>
                    Research Centers
                </a>

                <p class="px-4 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Events</p>

                <a href="{{ route('admin.events.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.events.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-calendar-alt w-4 text-center"></i>
                    Events
                </a>

                <p class="px-4 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Communication</p>

                @php $pendingCount = \App\Models\ContactSubmission::new()->count(); @endphp
                <a href="{{ route('admin.contacts.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.contacts.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-envelope w-4 text-center"></i>
                    Contact Forms
                    @if($pendingCount > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 min-w-[20px] text-center leading-none">{{ $pendingCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.newsletter.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.newsletter.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-bell w-4 text-center"></i>
                    Newsletter
                </a>

                @if(auth()->user()->isSuperAdmin())
                <p class="px-4 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Administration</p>

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.users.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-users w-4 text-center"></i>
                    Users
                </a>

                <a href="{{ route('admin.activity.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.activity.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-history w-4 text-center"></i>
                    Activity Logs
                </a>

                <a href="{{ route('admin.settings.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm transition
                          {{ request()->routeIs('admin.settings.*') ? 'bg-green-50 text-green-700 border-r-4 border-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <i class="fas fa-sliders-h w-4 text-center"></i>
                    Site Settings
                </a>
                @endif
            </nav>

            <!-- User + Logout -->
            <div class="border-t bg-white p-4">
                <div class="flex items-center mb-3">
                    <div class="w-8 h-8 bg-green-700 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="ml-2 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</p>
                    </div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-red-500 text-white py-1.5 rounded-lg hover:bg-red-600 transition text-sm font-medium">
                        <i class="fas fa-sign-out-alt mr-1"></i>Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm px-6 py-3 sticky top-0 z-10 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800">@yield('page_title', 'Dashboard')</h2>
                <a href="{{ url('/') }}" target="_blank" class="text-green-700 hover:text-green-800 text-sm font-medium">
                    <i class="fas fa-external-link-alt mr-1"></i>View Website
                </a>
            </header>

            <div class="p-6">
                @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>{{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>{{ session('error') }}
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>