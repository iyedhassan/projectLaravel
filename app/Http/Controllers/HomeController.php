<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
// Assuming your Sessions/Courses model is named Course
use App\Models\Course;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch the data needed for your landing page design
        $latestCourses = Course::with('author')->latest()->take(3)->get();

        return Inertia::render('Home', [
            'sessions' => $latestCourses, // Matches the 'sessions' prop in Home.vue
        ]);
    }
}
