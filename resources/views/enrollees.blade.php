@extends('layouts.app')

@section('title', 'Enrollees')
@section('page_heading', 'Enrollees')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div class="flex space-x-3">
            <form action="{{ route('enrollees.import') }}" method="POST" enctype="multipart/form-data" class="flex space-x-2">
                @csrf
                <input type="file" name="file" class="border rounded p-2">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded">Import</button>
            </form>

            <a href="{{ route('enrollees.export') }}" class="bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded">Export</a>
        </div>
    </div>

    {{-- Filter form --}}
    <div class="bg-white p-6 rounded-xl shadow mb-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Filter Enrollment Groups</h2>
        <form method="GET" action="{{ route('enroll') }}" class="space-y-4">
            <div class="flex space-x-4">
                <div class="flex-1">
                    <label for="school_year" class="block text-sm font-medium text-gray-700">School Year</label>
                    <select name="school_year" id="school_year" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2">
                        <option value="">-- All School Years --</option>
                        @php $currentYear = request('school_year'); @endphp
                        @isset($allYears)
                        @foreach ($allYears as $year)
                        <option value="{{ $year }}" {{ $currentYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                        @endisset
                    </select>
                </div>

                <div class="flex-1">
                    <label for="campus_name" class="block text-sm font-medium text-gray-700">Campus Name</label>
                    <select name="campus_name" id="campus_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2">
                        <option value="">-- All Campuses --</option>
                        @php $currentCampus = request('campus_name'); @endphp
                        @isset($allCampuses)
                        @foreach ($allCampuses as $campus)
                        <option value="{{ $campus }}" {{ $currentCampus == $campus ? 'selected' : '' }}>{{ $campus }}</option>
                        @endforeach
                        @endisset
                    </select>
                </div>

                <div class="flex-1"></div>
            </div>

            <div class="flex space-x-4 pt-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">Apply Filters</button>
                <a href="{{ route('enroll') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold px-4 py-2 rounded">Clear Filters</a>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-900 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold">School Year</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Campus Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Total Students</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($studentGroups as $group)
                <tr>
                    <td class="px-6 py-4">{{ $group->school_year }}</td>
                    <td class="px-6 py-4">{{ $group->campus_name }}</td>
                    <td class="px-6 py-4">{{ $group->total_students }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('enrollees.view', ['campus_name' => $group->campus_name, 'school_year' => $group->school_year]) }}" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-3 py-1 text-sm rounded">View Enrollees ({{ $group->total_students }})</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No enrollment records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
