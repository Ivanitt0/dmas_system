<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    // Add a constructor to accept filters
    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * Get students, potentially filtered
     */
    public function collection()
    {
        $query = Student::select(
            'name',
            'gender',
            'email',
            'course',
            'year_level',
            'semester',
            'school_year',
            'campus_name'
        );

        // Apply filters conditionally
        if (!empty($this->filters)) {
            // Apply mandatory filters: school_year and campus_name
            if (isset($this->filters['school_year'])) {
                $query->where('school_year', $this->filters['school_year']);
            }
            if (isset($this->filters['campus_name'])) {
                $query->where('campus_name', $this->filters['campus_name']);
            }

            // Apply optional filters ONLY if they have a non-empty value
            if (!empty($this->filters['semester'])) {
                $query->where('semester', $this->filters['semester']);
            }
            if (!empty($this->filters['year_level'])) {
                $query->where('year_level', $this->filters['year_level']);
            }
        }

        // Always order by School Year and Name for clarity
        $query->orderBy('school_year', 'desc')->orderBy('name', 'asc');

        return $query->get();
    }

    /**
     * Map each student row for Excel
     */
    public function map($student): array
    {
        static $i = 1;

        return [
            $i++, // Number column
            $student->name ?? 'N/A',
            $student->gender ?? 'N/A',
            $student->email ?? 'N/A',
            $student->course ?? 'N/A',
            $student->year_level ?? 'N/A',
            $student->semester ?? 'N/A',
            $student->school_year ?? 'N/A',
            $student->campus_name ?? 'N/A',
        ];
    }

    /**
     * Set the headings for Excel
     */
    public function headings(): array
    {
        return [
            '#', // Serial Number
            'Name',
            'Gender',
            'Email',
            'Course',
            'YearLevel',
            'Semester',
            'School Year',
            'Campus Name',
        ];
    }
}
