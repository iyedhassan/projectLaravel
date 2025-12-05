<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Course;
use App\Http\Requests\StoreReviewRequest;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(StoreReviewRequest $request, Course $course)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['course_id'] = $course->id;

        // Prevent duplicate review? (optional)
        $existing = Review::where('user_id', auth()->id())->where('course_id', $course->id)->first();
        if($existing) {
            $existing->update($data);
            return back()->with('success','Votre avis a été mis à jour.');
        }

        Review::create($data);
        return back()->with('success','Merci pour votre avis.');
    }
}

