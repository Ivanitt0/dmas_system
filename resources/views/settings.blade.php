<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSU Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex h-screen bg-gray-100">

    <!-- Left Sidebar -->
    <aside class="w-64 bg-blue-900 text-white flex flex-col">
        <!-- Logo and Name -->
        <div class="flex flex-col items-center justify-center h-32 border-b border-blue-800">
            <img src="{{ asset('images/psu.png') }}" alt="PSU Logo" class="h-12 w-auto mb-2">
            <span class="font-bold text-lg">Data Management Analytics System</span>
        </div>

        <nav class="flex-1 p-6">
            <ul class="space-y-4">
                <li>
                    <a href="{{ route('dashboard') }}" class="flex items-center p-2 rounded hover:bg-blue-700">
                        <span class="ml-2 font-semibold">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('enroll') }}" class="flex items-center p-2 rounded hover:bg-blue-700">
                        <span class="ml-2 font-semibold">Enrollees</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('accounts') }}" class="flex items-center p-2 rounded hover:bg-blue-700">
                        <span class="ml-2 font-semibold">Accounts</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('settings') }}" class="flex items-center p-2 rounded hover:bg-blue-700">
                        <span class="ml-2 font-semibold">Settings</span>
                    </a>
                </li>
            </ul>

        </nav>

        <div class="p-6 border-t border-blue-800">
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                class="block p-2 rounded hover:bg-blue-700 font-semibold">
                Logout
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>  
    </aside>

    <!-- Main content -->
    <main class="flex-1 p-10 overflow-auto">

    </main>

</body>

</html>