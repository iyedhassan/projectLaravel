<?php
// app/Http/Controllers/ResourceController.php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        // 1. Capture the 'topic' filter (defaulting to null/all)
        $selectedTopic = $request->query('topic');

        // 2. Start the query builder
        $query = Resource::query();

        // 3. Apply the filtering logic
        if ($selectedTopic) {
            $query->where('topic', $selectedTopic);
        }

        // Order by latest created first
        $query->orderBy('created_at', 'desc');

        // 4. Get all available topics for the filter dropdown
        $topics = Resource::distinct()->pluck('topic')->sort()->toArray();

        // 5. Fetch the data and render the page
        $resources = $query->get();

        return Inertia::render('ResourcesIndex', [
            'resources' => $resources,
            // Pass the available topics and current filter state to the frontend
            'topics' => $topics,
            'filters' => [
                'topic' => $selectedTopic,
            ],
        ]);
    }
}
