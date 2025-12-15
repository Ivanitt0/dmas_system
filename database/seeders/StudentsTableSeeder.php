<?php

namespace Database\Seeders;

use Illuminate\Database\seeders;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentsTableSeeder extends Seeder
{
    public function run()
    {
        $students = [
            [
                'name' => 'Juan Dela Cruz',
                'gender' => 'Male',
                'email' => 'juan@example.com',
                'course' => 'BSIT',
                'year_level' => '1',
                'semester' => '1st',
                'school_year' => '2025-2026',
                'campus_name' => 'Pangasinan State University - Urdaneta',
            ],
            [
                'name' => 'Maria Santos',
                'gender' => 'Female',
                'email' => 'maria@example.com',
                'course' => 'BSCS',
                'year_level' => '1',
                'semester' => '1st',
                'school_year' => '2025-2026',
                'campus_name' => 'Pangasinan State University - Urdaneta',
            ],
            [
                'name' => 'Pedro Reyes',
                'gender' => 'Male',
                'email' => 'pedro@example.com',
                'course' => 'BSIT',
                'year_level' => '1',
                'semester' => '1st',
                'school_year' => '2025-2026',
                'campus_name' => 'Pangasinan State University - Urdaneta',
            ],
            [
                'name' => 'Ana Lopez',
                'gender' => 'Female',
                'email' => 'ana@example.com',
                'course' => 'BSCS',
                'year_level' => '1',
                'semester' => '1st',
                'school_year' => '2025-2026',
                'campus_name' => 'Pangasinan State University - Urdaneta',
            ],
            [
                'name' => 'Juan Dela Cruz',
                'gender' => 'Male',
                'email' => 'juan@example.com',
                'course' => 'BSIT',
                'year_level' => '1',
                'semester' => '2nd',
                'school_year' => '2025-2026',
                'campus_name' => 'Pangasinan State University - Urdaneta',
            ],
            [
                'name' => 'Maria Santos',
                'gender' => 'Female',
                'email' => 'maria@example.com',
                'course' => 'BSCS',
                'year_level' => '1',
                'semester' => '2nd',
                'school_year' => '2025-2026',
                'campus_name' => 'Pangasinan State University - Urdaneta',
            ],
            [
                'name' => 'Pedro Reyes',
                'gender' => 'Male',
                'email' => 'pedro@example.com',
                'course' => 'BSIT',
                'year_level' => '1',
                'semester' => '2nd',
                'school_year' => '2025-2026',
                'campus_name' => 'Pangasinan State University - Urdaneta',
            ],
            [
                'name' => 'Rin',
                'gender' => 'Female',
                'email' => 'ana@example.com',
                'course' => 'BSCS',
                'year_level' => '1',
                'semester' => '2nd',
                'school_year' => '2025-2026',
                'campus_name' => 'Pangasinan State University - Urdaneta',
            ],
            [
                'name' => 'Juana Dela Cruz',
                'gender' => 'Male',
                'email' => 'juan@example.com',
                'course' => 'BSIT',
                'year_level' => '2',
                'semester' => '2nd', // Changed
                'school_year' => '2026-2027', // Changed
                'campus_name' => 'Pangasinan State University - Asingan', // Changed
            ],
            [
                'name' => 'Maria Santos',
                'gender' => 'Female',
                'email' => 'maria@example.com',
                'course' => 'BSCS',
                'year_level' => '2',
                'semester' => '2nd', // Changed
                'school_year' => '2026-2027', // Changed
                'campus_name' => 'Pangasinan State University - Asingan', // Changed
            ],
            [
                'name' => 'Pedro12 Reyes',
                'gender' => 'Male',
                'email' => 'pedro@example.com',
                'course' => 'BSIT',
                'year_level' => '2',
                'semester' => '2nd', // Changed
                'school_year' => '2026-2027', // Changed
                'campus_name' => 'Pangasinan State University - Asingan', // Changed
            ],
            [
                'name' => 'Ana Lopez',
                'gender' => 'Female',
                'email' => 'ana@example.com',
                'course' => 'BSCS',
                'year_level' => '2',
                'semester' => '2nd', // Changed
                'school_year' => '2026-2027', // Changed
                'campus_name' => 'Pangasinan State University - Asingan', // Changed
            ],

        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}
