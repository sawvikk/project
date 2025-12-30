<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;



class StudentService
{
    /**
     * Get a list of all students, ordered by name, with courses eager-loaded.
     */
    public function getAllStudents(): Collection
    {
        return Student::with(['courses', 'profile', 'birthplace','ides'])->orderBy('name')->get();
    }

    /**
     * Get a single student by ID, eager loading their courses.
     */
    public function getStudentWithDetails(int $studentId): ?Student
    {
        return Student::with(['courses', 'profile', 'birthplace','ides'])->find($studentId);
    }

    public function createStudent(array $data): Student
    {
        $studentData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'birthplace_id' => $data['birthplace_id']
        ];

        $profileData = [
            'age' => $data['age'],
            'father_name' => $data['father_name'],
            'mother_name' => $data['mother_name'],
        ];

        return DB::transaction(function () use ($studentData, $profileData) {

            $student = Student::create($studentData);
            $student->profile()->create($profileData);
            return $student;
        });
    }
    /**
     * Update an existing student record.
     */
    public function updateStudent(Student $student, array $data): Student
    {
        $studentData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'birthplace_id' => $data['birthplace_id'] ?? $student->birthplace_id,
        ];
        $profileData = [
            'age' => $data['age'],
            'father_name' => $data['father_name'],
            'mother_name' => $data['mother_name'],
        ];

        return DB::transaction(function () use ($student, $studentData, $profileData) {

            $student->update($studentData);
            $student->profile()->updateOrCreate(
                ['student_id' => $student->id],
                $profileData
            );

            return $student->load(['profile','birthplace']);
        });
    }

    public function getStudentsByBirthplace(int $birthplaceId): Collection
    {
        return Student::where('birthplace_id', $birthplaceId)->get();
    }

    /**
     * Delete a student record.
     */
    public function deleteStudent(Student $student): void
    {
        $student->delete();
    }

    public function syncIdes(Student $student, array $ideIds): array
    {
        return $student->ides()->sync($ideIds);
    }

    /**
     * Synchronize a student's enrolled courses (Many-to-Many update).
     */
    public function syncCourses(Student $student, array $courseIds): array
    {
        return $student->courses()->sync($courseIds);
    }

    /**
     * Detach a single course from a student.
     */
    public function detachCourse(Student $student, int $courseId): int
    {
        return $student->courses()->detach($courseId);
    }
}
