<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Imports\StudentsImport;
use App\Exports\StudentsExport;
use Maatwebsite\Excel\Facades\Excel;

class EnrollController extends Controller
{
    public function index(Request $request)
    {
        // 1. Fetch ALL unique filter options from the database
        $allYears = Student::select('school_year')
            ->distinct()
            ->orderBy('school_year', 'desc')
            ->pluck('school_year');

        $allCampuses = Student::select('campus_name')
            ->distinct()
            ->orderBy('campus_name', 'asc')
            ->pluck('campus_name');


        // 2. Start query for the main table groups
        $studentGroups = Student::select(
            'school_year',
            'campus_name'
        )
            ->selectRaw('COUNT(*) as total_students');

        // 3. Apply Filters from the request

        // Filter by single School Year
        if ($request->filled('school_year')) {
            $studentGroups->where('school_year', $request->school_year);
        }

        // Filter by Campus Name
        if ($request->filled('campus_name')) {
            $studentGroups->where('campus_name', $request->campus_name);
        }

        // 4. Finalize grouping and ordering (Grouped only by fields in the summary table)
        $studentGroups = $studentGroups
            ->groupBy('school_year', 'campus_name')
            ->orderBy('school_year', 'desc')
            ->orderBy('campus_name', 'asc')
            ->get();

        // Pass all necessary data to the view
        return view('enrollees', compact('studentGroups', 'allYears', 'allCampuses'));
    }

    public function viewEnrollees(Request $request)
    {
        // Start building the query with the required filters
        $students = Student::where('school_year', $request->school_year)
            ->where('campus_name', $request->campus_name);

        // CONDITIONAL FILTERING: (Kept the same for flexibility)
        // Only filter by 'year_level' if the request provides it
        $students->when($request->year_level, function ($query, $yearLevel) {
            return $query->where('year_level', $yearLevel);
        });

        // Only filter by 'semester' if the request provides it
        $students->when($request->semester, function ($query, $semester) {
            return $query->where('semester', $semester);
        });

        // Execute the query
        $students = $students->orderBy('name')->get();

        return view('filtered_enrollees', [
            'students' => $students,
            'period' => $request->only(
                'school_year',
                'semester',
                'year_level',
                'campus_name'
            )
        ]);
    }

    public function export(Request $request)
    {
        // Capture filters including campus_name
        $filters = $request->only([
            'school_year',
            'semester',
            'year_level',
            'campus_name'
        ]);

        $fileName = 'students';

        // Use a cleaner file name generation
        $parts = [];
        if (!empty($filters['campus_name'])) $parts[] = $filters['campus_name'];
        if (!empty($filters['school_year'])) $parts[] = $filters['school_year'];
        if (!empty($filters['semester'])) $parts[] = $filters['semester'];
        if (!empty($filters['year_level'])) $parts[] = $filters['year_level'];

        if (!empty($parts)) {
            $fileName = 'enrollees_' . implode('_', $parts);
        } else {
            $fileName = 'all_enrollees_' . now()->format('Ymd_His');
        }

        // Pass filters to StudentsExport
        return Excel::download(
            new \App\Exports\StudentsExport($filters),
            $fileName . '.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        try {
            // The StudentsImport now handles complex update/delete logic
            Excel::import(new \App\Imports\StudentsImport, $request->file('file'));

            // Updated message to reflect the custom update/delete functionality
            return redirect()->back()->with('success', 'Students imported successfully. Enrollment records were updated, and enrollment period changes (Semester/Year Level) were reflected by replacing the old record.');
        } catch (\Exception $e) {
            // Provide better feedback on import failure
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
}
