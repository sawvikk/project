<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Services\CourseService;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Inertia\Inertia;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    protected CourseService $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = $this->courseService->getAllCourses();

        $responseData = ['courses' => $courses];
        return Inertia::render('Courses/Index', $responseData);
    }

    public function create()
    {
        return Inertia::render('Courses/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();
        $this->courseService->createCourse($validated);

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified resource.
     * Laravel's Route Model Binding provides the Course model.
     */
    public function show(Course $course)
    {
        $responseData = ['course' => $course];
        return Inertia::render('Courses/Show', $responseData);
    }


    public function edit(Course $course)
    {
        $responseData = ['course' => $course];
        return Inertia::render('Courses/Edit', $responseData);
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $validated = $request->validated();
        $this->courseService->updateCourse($course, $validated);

        return redirect()->route('courses.index')->with('success', 'Course details updated successfully.');
    }

    public function destroy(Course $course)
    {
        $this->courseService->deleteCourse($course);
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }
}
