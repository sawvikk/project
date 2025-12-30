<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use App\Models\Birthplace;
use App\Services\IdeService;
use App\Services\StudentService;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Services\CourseService;
use Illuminate\Http\Request;
use Inertia\Inertia;


class StudentController extends Controller
{
    protected StudentService $studentService;
    protected CourseService $courseService;
    protected IdeService $ideService;


    public function __construct(StudentService $studentService, CourseService $courseService, IdeService $ideService)
    {
        $this->studentService = $studentService;
        $this->courseService = $courseService;
        $this->ideService = $ideService;
    }

    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     // Service already updated to eager load 'birthplace'
    //     $students = $this->studentService->getAllStudents();
    //     dd($students->first()->ides->toArray());
    //     return Inertia::render('Students/Index', [
    //         'students' => $students,
    //         'sawvik' => [1, 2, 3]
    //     ]);
    // }

    public function index()
{ 

    $students = $this->studentService->getAllStudents();
    // echo $students;
    return Inertia::render('Students/Index', [
        'students' => $students
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $availableCourses = $this->courseService->getCourseLookupData();
        $availableIdes = $this->ideService->getIdeLookupData(); // Using Service
        // Fetch birthplaces so the user can select one in the form
        $birthplaces = Birthplace::select('id', 'district', 'country')->get();

        $responseData = [
            'availableCourses' => $availableCourses,
            'birthplaces' => $birthplaces, // Sent to Inertia
            'availableIdes' => $availableIdes
        ];

        return Inertia::render('Students/Create', $responseData);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        $validated = $request->validated();

        // The service now handles birthplace_id inside createStudent
        $student = $this->studentService->createStudent($validated);

        if (isset($validated['course_ids'])) {
            $this->studentService->syncCourses($student, $validated['course_ids']);
        }
        if (isset($validated['ide_ids'])) {
            $this->studentService->syncIdes($student, $validated['ide_ids']);
        }

        return redirect()->route('students.index')
            ->with('success', 'Student profile created with birthplace and courses.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $studentWithDetails = $this->studentService->getStudentWithDetails($student->id);

        if (!$studentWithDetails) {
            return redirect()->route('students.index')->with('error', 'Student not found.');
        }

        return Inertia::render('Students/Show', [
            'student' => $studentWithDetails
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $studentWithDetails = $this->studentService->getStudentWithDetails($student->id);
        $availableCourses = $this->courseService->getCourseLookupData();

        // Fetch birthplaces for the dropdown
        $birthplaces = Birthplace::select('id', 'district', 'country')->get();

        return Inertia::render('Students/Edit', [
            'student' => $studentWithDetails,
            'availableCourses' => $availableCourses,
            'availableIdes'    => $this->ideService->getIdeLookupData(),
            'birthplaces' => $birthplaces
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $validated = $request->validated();

        // Service handles updating main data, profile, and birthplace_id
        $this->studentService->updateStudent($student, $validated);

        if (isset($validated['course_ids'])) {
            $this->studentService->syncCourses($student, $validated['course_ids']);
        }

        if (isset($validated['ide_ids'])) {
            $this->studentService->syncIdes($student, $validated['ide_ids']);
        }

        return redirect()->route('students.index')
            ->with('success', 'Student details and birthplace updated successfully.');
    }

    /**
     * Update only the courses/enrollment.
     */
    public function updateCourses(Request $request, Student $student)
    {
        $validated = $request->validate([
            'course_ids' => ['required', 'array'],
            'course_ids.*' => ['integer', 'exists:courses,id'],
        ]);

        $this->studentService->syncCourses($student, $validated['course_ids']);

        return redirect()->route('students.index')
            ->with('success', 'Student enrollment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $this->studentService->deleteStudent($student);
        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
