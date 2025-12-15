<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PSU Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="flex h-screen bg-gray-100" x-data="{ sidebarOpen: true }">

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'w-64' : 'w-16'" class="bg-blue-900 text-white flex flex-col transition-width duration-200 ease-in-out">
        <div class="flex items-center justify-between p-4 border-b border-blue-800">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/psu.png') }}" alt="PSU Logo" class="h-10 w-auto">
                <span x-show="sidebarOpen" class="font-bold text-lg">Data Management</span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded hover:bg-blue-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM4 15a1 1 0 100 2h12a1 1 0 100-2H4z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 p-3">
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('dashboard') }}" class="flex items-center p-2 rounded hover:bg-blue-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M3 3h4v4H3V3zM3 13h4v4H3v-4zM13 3h4v4h-4V3zM13 13h4v4h-4v-4z"/></svg>
                        <span x-show="sidebarOpen" class="ml-3 font-semibold">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('enroll') }}" class="flex items-center p-2 rounded hover:bg-blue-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M5 3a2 2 0 00-2 2v2h14V5a2 2 0 00-2-2H5zM3 9v4a2 2 0 002 2h10a2 2 0 002-2V9H3z"/></svg>
                        <span x-show="sidebarOpen" class="ml-3 font-semibold">Enrollees</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('accounts') }}" class="flex items-center p-2 rounded hover:bg-blue-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 4a2 2 0 110 4 2 2 0 010-4zM4 12a6 6 0 0112 0v2H4v-2z"/></svg>
                        <span x-show="sidebarOpen" class="ml-3 font-semibold">Accounts</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('settings') }}" class="flex items-center p-2 rounded hover:bg-blue-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M11.3 1.046a1 1 0 00-2.6 0l-.2.666a8.035 8.035 0 00-1.54.5L5.7 1.9A1 1 0 004.3 3.1l.5 1.26a8.12 8.12 0 00-.4 1.55l-.68.2a1 1 0 000 2.6l.68.2c.08.54.2 1.06.4 1.55l-.5 1.26a1 1 0 001.4 1.2l1.26-.5c.48.2 1 .32 1.55.4l.2.68a1 1 0 002.6 0l.2-.68c.54-.08 1.06-.2 1.55-.4l1.26.5a1 1 0 001.2-1.4l-.5-1.26c.2-.48.32-1 .4-1.55l.68-.2a1 1 0 000-2.6l-.68-.2a8.12 8.12 0 00-.4-1.55l.5-1.26A1 1 0 0014.3 1.9l-1.26.5a8.035 8.035 0 00-1.55-.4l-.19-.666z"/></svg>
                        <span x-show="sidebarOpen" class="ml-3 font-semibold">Settings</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="p-3 border-t border-blue-800">
            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center p-2 rounded hover:bg-blue-800 font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M3 10a1 1 0 011-1h8a1 1 0 110 2H4a1 1 0 01-1-1z"/></svg>
                    <span x-show="sidebarOpen" class="ml-3">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main content -->
    <main class="flex-1 overflow-auto">
        <header class="flex items-center justify-between bg-white p-4 border-b">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded hover:bg-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
                <h1 class="text-2xl font-bold text-gray-800">@yield('page_heading', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-4">
                <div>
                    <input type="search" placeholder="Search enrollees or programs..." class="px-4 py-2 border rounded-lg w-64 focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-600">{{ Auth::user()->name ?? 'User' }}</span>
                    <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">{{ Auth::user()->role ?? '' }}</span>
                    <img src="{{ asset('images/avatar.png') }}" alt="avatar" class="h-8 w-8 rounded-full">
                </div>
            </div>
        </header>

        <div class="p-6">
            @yield('content')
        </div>
    </main>

    @yield('scripts')

</body>

</html>
