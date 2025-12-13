<?php

// app/Http/Controllers/Admin/DashboardController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // Fetch any stats or data needed for the admin view
        $stats = [
            'userCount' => User::count(),
            'pendingReviews' => Review::pending()->count(),
        ];

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
        ]);
    }
}
