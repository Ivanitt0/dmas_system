<?php

namespace App\Imports;

use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class StudentsImport implements ToModel, WithStartRow
{
    /**
     * Define the starting row.
     */
    public function startRow(): int
    {
        return 2;
    }

    public function model(array $row)
    {
        // 1. Capture and Normalize Data
        // Use strtolower() on all unique keys to ensure consistent database matching and prevent casing errors.
        $email = strtolower(trim($row[3] ?? ''));
        $schoolYear = strtolower(trim($row[7] ?? ''));
        $semester = strtolower(trim($row[6] ?? ''));
        $yearLevel = strtolower(trim($row[5] ?? ''));
        $campusName = strtolower(trim($row[8] ?? ''));

        // Skip row if essential keys are missing
        if (empty($email) || empty($schoolYear)) {
            return null;
        }

        // Basic email validation: skip invalid emails
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Log::warning('Skipping import row: invalid email', ['email' => $email, 'row' => $row]);
            return null;
        }

        // The full set of keys that define the DESIRED (new) enrollment state
        $fullKeys = [
            'email'       => $email,
            'school_year' => $schoolYear,
            'semester'    => $semester,
            'year_level'  => $yearLevel,
            'campus_name' => $campusName,
        ];

        // Data to update/create (includes personal details and normalized keys)
        $dataToUpdate = [
            'name'        => trim($row[1] ?? null),
            'gender'      => trim($row[2] ?? null),
            'course'      => trim($row[4] ?? null),

            // Ensure the normalized keys are also set in the database
            'email'       => $email,
            'school_year' => $schoolYear,
            'semester'    => $semester,
            'year_level'  => $yearLevel,
            'campus_name' => $campusName,
        ];

        // --- CUSTOM "UPDATE/DELETE OLD/CREATE NEW" LOGIC ---

        // Step 1: Check if the exact enrollment record already exists
        $existing = Student::where($fullKeys)->first();

        if ($existing) {
            // SCENARIO 1: Exact match found. This handles simple content updates (Name, Course, etc.)
            $existing->update($dataToUpdate);
            return $existing;
        }

        // Step 2: Check for an OLD record that needs to be deleted (Semester/Year Level has changed)

        // Define the common keys (identity + school period)
        $studentCommonKeys = [
            'email'       => $email,
            'school_year' => $schoolYear,
            'campus_name' => $campusName,
        ];

        // Find any records for this student/year/campus that have DIFFERENT semester/year_level values 
        $oldRecords = Student::where($studentCommonKeys)
            ->where(function ($query) use ($semester, $yearLevel) {
                // Look for records where the semester OR year_level is NOT what we are importing
                $query->where('semester', '!=', $semester)
                    ->orWhere('year_level', '!=', $yearLevel);
            })
            ->get();

        try {
            // Use a transaction so we don't delete old records and fail to create the new one.
            return DB::transaction(function () use ($oldRecords, $dataToUpdate) {
                if ($oldRecords->isNotEmpty()) {
                    $oldRecordIds = $oldRecords->pluck('id')->all();
                    Student::destroy($oldRecordIds);
                }

                return Student::create($dataToUpdate);
            });
        } catch (\Exception $e) {
            // Log and skip the problematic row instead of letting the entire import fail
            Log::error('Student import failed for row', ['error' => $e->getMessage(), 'row' => $row]);
            return null;
        }
    }
}
