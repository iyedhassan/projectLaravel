<?php

namespace App\Http\Controllers;

use App\Models\Session; // 💡 Import your new model
use Illuminate\Http\Request;
use Inertia\Inertia;

class SessionController extends Controller
{
    /**
     * Display a listing of the resource (the Sessions Index page).
     * Handles search and topic filtering.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        // 1. Get the filter parameters from the request query string
        $search = $request->input('search');
        $topic = $request->input('topic');

        // 2. Start the database query, defaulting to the latest sessions
        $sessionsQuery = Session::query()
            ->latest(); // Start with latest first

        // 3. Apply the 'Search' filter
        // We look for the search term in the title OR the speaker name.
        if ($search) {
            $sessionsQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('speaker', 'like', "%{$search}%");
            });
        }

        // 4. Apply the 'Topic' filter
        // Only apply if a topic is selected and it's not the default 'All'.
        if ($topic && $topic !== 'All') {
            $sessionsQuery->where('topic', $topic);
        }

        // 5. Execute the query and retrieve the filtered sessions
        // We use paginate() if you expect many results, or just get() for simplicity.
        // Using get() for now, like your initial setup.
        $sessions = $sessionsQuery->get();

        // 6. Render the SessionsIndex Vue component
        return Inertia::render('SessionsIndex', [
            // Pass the filtered sessions data to the Vue component
            'sessions' => $sessions,

            // Pass the current filter values back to the Vue component
            // This is CRUCIAL for keeping the filter inputs filled out.
            'filters' => [
                'search' => $search,
                'topic' => $topic,
            ],

            // Optional: Pass the full list of topics for the dropdown
            'topicOptions' => ['All', 'Algorithms', 'Data Structures', 'Techniques'],
        ]);
    }
}
