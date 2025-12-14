<?php

// app/Http/Controllers/ContestController.php

namespace App\Http\Controllers;

use App\Models\Contest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContestController extends Controller
{
    public function index(Request $request)
    {
        // 1. Capture the 'filter' request parameter (defaulting to 'upcoming')
        $filter = $request->query('filter', 'upcoming');

        // 2. Start the query builder
        $query = Contest::query();

        // 3. Apply the date filtering logic
        if ($filter === 'past') {
            // Show contests that have already finished
            $query->where('start_time', '<', now())->orderBy('start_time', 'desc');
        } else {
            // Default to 'upcoming' (and 'today') contests
            $query->where('start_time', '>=', now())->orderBy('start_time', 'asc');
        }

        // 4. Fetch the data and render the page
        $contests = $query->get();

        return Inertia::render('ContestsIndex', [
            'contests' => $contests,
            // Pass the currently applied filter back to the frontend
            'filters' => [
                'filter' => $filter,
            ],
            // Pass the filter options for the UI
            'filterOptions' => ['upcoming', 'past'],
        ]);
    }
}
