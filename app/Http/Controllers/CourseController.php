<?php


namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use App\Models\Course;


class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('author')->paginate(10);

        return Inertia::render('Courses/Index', [
            'courses' => $courses,
        ]);
    }

    public function show(Course $course)
    {
        $course->load(['reviews', 'chapters']); // Load related data

        return Inertia::render('Courses/Show', [
            'course' => $course,
        ]);
    }

    // ... other methods
}
