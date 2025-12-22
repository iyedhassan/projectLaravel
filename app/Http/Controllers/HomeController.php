<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Contest;
use App\Models\Resource;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch the latest 3 Sessions
        $latestSessions = Session::orderBy('date_scheduled', 'desc')->take(3)->get();

        // Fetch the next 3 Upcoming Contests (start_time in the future)
        $upcomingContests = Contest::where('start_time', '>=', now())
            ->orderBy('start_time', 'asc')
            ->take(3)
            ->get();

        // Fetch the 3 most recently added Resources
        $latestResources = Resource::orderBy('created_at', 'desc')->take(3)->get();

        return Inertia::render('Home', [ // Assuming your home page is named Home.vue
            'sessions' => $latestSessions,
            'contests' => $upcomingContests,
            'resources' => $latestResources,
        ]);
    }
}
