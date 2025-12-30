<?php

namespace App\Services;

use App\Models\Course;
use Illuminate\Support\Collection;

class CourseService
{

    public function getCourseData()
    {
        $availableCourses = Course::select('id', 'title', 'code')->get();

        return $availableCourses;
    }

    public function getCourseLookupData(): Collection
    {
        $availableCourses = $this->getCourseData();

        return $availableCourses->map(function ($course) {
            return [
                'id' => $course->id,
                'display_name' => "{$course->title} ({$course->code})",
            ];
        });
    }

    public function getAllCourses(): Collection
    {
        return Course::orderBy('title')->get();
    }

    /**
     * Get a single course by ID.
     */
    public function getCourse(int $courseId): ?Course
    {
        return Course::find($courseId);
    }
    

   
    public function createCourse(array $data): Course
    {
        return Course::create($data);
    }

    /**
     * Update an existing course record.
     */
    public function updateCourse(Course $course, array $data): Course
    {
        $course->update($data);
        return $course;
    }

    /**
     * Delete a course record.
     */
    public function deleteCourse(Course $course): void
    {
        $course->delete();
    }
}
