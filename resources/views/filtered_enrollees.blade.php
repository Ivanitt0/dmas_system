<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filtered Enrollees - PSU Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex h-screen bg-gray-100">

    <aside class="w-64 bg-blue-900 text-white flex flex-col">
        <div class="flex flex-col items-center justify-center h-32 border-b border-blue-800">
            <img src="{{ asset('images/psu.png') }}" alt="PSU Logo" class="h-12 w-auto mb-2">
            <span class="font-bold text-lg">Data Management Analytics System</span>
        </div>

        <nav class="flex-1 p-6">
            <ul class="space-y-4">
                <li><a href="{{ route('dashboard') }}" class="flex items-center p-2 rounded hover:bg-blue-700">
                        <span class="ml-2 font-semibold">Dashboard</span>
                    </a></li>
                <li><a href="{{ route('enroll') }}" class="flex items-center p-2 rounded bg-blue-700">
                        <span class="ml-2 font-semibold">Enrollees</span>
                    </a></li>
                <li><a href="{{ route('accounts') }}" class="flex items-center p-2 rounded hover:bg-blue-700">
                        <span class="ml-2 font-semibold">Accounts</span>
                    </a></li>
                <li><a href="{{ route('settings') }}" class="flex items-center p-2 rounded hover:bg-blue-700">
                        <span class="ml-2 font-semibold">Settings</span>
                    </a></li>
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

    <main class="flex-1 p-10 overflow-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">
            All Enrollees: {{ $period['school_year'] }} - {{ $period['campus_name'] }}
        </h1>
        <a href="{{ route('enroll') }}" class="text-blue-500 hover:underline mb-6 block">&larr; Back to Enrollment Groups</a>

        <div class="bg-white p-6 rounded-xl shadow mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Filter Student List</h2>
            <form method="GET" action="{{ route('enrollees.view') }}" class="space-y-4">
                <input type="hidden" name="school_year" value="{{ $period['school_year'] }}">
                <input type="hidden" name="campus_name" value="{{ $period['campus_name'] }}">

                <div class="flex space-x-4">
                    <div class="flex-1">
                        <label for="year_level" class="block text-sm font-medium text-gray-700">Year Level</label>
                        <select name="year_level" id="year_level" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2">
                            <option value="">-- All Year Levels (1st - 4th) --</option>
                            @php $currentYear = $period['year_level'] ?? ''; @endphp
                            <option value="1st Year" {{ $currentYear == '1st Year' ? 'selected' : '' }}>1st Year</option>
                            <option value="2nd Year" {{ $currentYear == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                            <option value="3rd Year" {{ $currentYear == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                            <option value="4th Year" {{ $currentYear == '4th Year' ? 'selected' : '' }}>4th Year</option>
                        </select>
                    </div>

                    <div class="flex-1">
                        <label for="semester" class="block text-sm font-medium text-gray-700">Semester</label>
                        <select name="semester" id="semester" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2">
                            <option value="">-- All Semesters (1st & 2nd) --</option>
                            @php $currentSem = $period['semester'] ?? ''; @endphp
                            <option value="1st Sem" {{ $currentSem == '1st Sem' ? 'selected' : '' }}>1st Semester</option>
                            <option value="2nd Sem" {{ $currentSem == '2nd Sem' ? 'selected' : '' }}>2nd Semester</option>
                        </select>
                    </div>
                </div>

                <div class="flex space-x-4 pt-2">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">Apply Filters</button>
                    <a href="{{ route('enrollees.view', ['school_year' => $period['school_year'], 'campus_name' => $period['campus_name']]) }}" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold px-4 py-2 rounded">Clear Filters</a>
                </div>
            </form>
        </div>

        <div class="flex justify-between items-center mb-6">
            {{-- Import button points to the main import route --}}
            <form action="{{ route('enrollees.import') }}" method="POST" enctype="multipart/form-data" class="flex space-x-2">
                @csrf
                <input type="file" name="file" class="border rounded p-2">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded">Import</button>
            </form>

            {{-- Export button passes ALL current filter parameters --}}
            <a href="{{ route('enrollees.export', [
                'school_year' => $period['school_year'],
                'campus_name' => $period['campus_name'],
                'semester' => $period['semester'] ?? '', // Pass optional filters
                'year_level' => $period['year_level'] ?? '', // Pass optional filters
            ]) }}" class="bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded">
                Export Current List ({{ $students->count() }})
            </a>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl shadow mt-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-blue-900 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">#</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Name</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Gender</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Email</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Course</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Year Level</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Semester</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">School Year</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Campus Name</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($students as $student)
                    <tr>
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">{{ $student->name }}</td>
                        <td class="px-6 py-4">{{ $student->gender }}</td>
                        <td class="px-6 py-4">{{ $student->email }}</td>
                        <td class="px-6 py-4">{{ $student->course }}</td>
                        <td class="px-6 py-4">{{ $student->year_level }}</td>
                        <td class="px-6 py-4">{{ $student->semester }}</td>
                        <td class="px-6 py-4">{{ $student->school_year }}</td>
                        <td class="px-6 py-4">{{ $student->campus_name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">No students found for this enrollment period.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>