<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data for Enrollment Trend Graph (Total Enrollments per Year)
        $enrollmentData = Student::select('school_year')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('school_year')
            ->orderBy('school_year', 'asc')
            ->get();

        // 2. Data for Gender Breakdown Graph (Enrollments per Year by Gender)
        $genderData = Student::select('school_year', 'gender')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('school_year', 'gender')
            ->whereIn('gender', ['Male', 'Female'])
            ->orderBy('school_year', 'asc')
            ->get();

        // 3. Data for Total Students Card (Unique Students)
        $totalStudents = Student::distinct('email')->count();

        // 4. Data for Total Male/Female Enrollments (All Years) <-- NEW QUERY
        $totalGenderCounts = Student::select('gender')
            ->selectRaw('COUNT(*) as total_count')
            ->whereIn('gender', ['Male', 'Female'])
            ->groupBy('gender')
            ->get()
            ->keyBy('gender'); // Keys the collection by 'gender' for easy access (e.g., $totalGenderCounts['Male'])

        // 5. Pass all data to the view
        return view('dashboard', [
            'enrollmentData' => $enrollmentData,
            'genderData' => $genderData,
            'totalStudents' => $totalStudents,
            'totalGenderCounts' => $totalGenderCounts, // <-- NEW DATA PASSED
        ]);
    }
}
