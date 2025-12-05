<?php

namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;

class CourseController extends Controller
{







    public function __construct()
    {
        // seules certaines actions nécessitent auth
        $this->middleware('auth')->except(['index','show']);
    }

    /**
     * Display a listing of the courses with filters and sorting.
     */
    public function index(Request $request)
    {
        $query = Course::query();

        // Search by title or description
        if ($q = $request->input('q')) {
            $query->where(function($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        // filter by category
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        // filter by difficulty range (min/max)
        if ($min = $request->input('min_difficulty')) {
            $query->where('difficulty', '>=', (int)$min);
        }
        if ($max = $request->input('max_difficulty')) {
            $query->where('difficulty', '<=', (int)$max);
        }

        // filter new courses (added last 30 days)
        if ($request->input('new_only')) {
            $query->where('created_at', '>=', now()->subDays(30));
        }

        // sorting
        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');

        // whitelist of allowed sort columns
        $allowed = ['created_at','title','difficulty'];
        if (!in_array($sort, $allowed)) $sort = 'created_at';
        if (!in_array($direction, ['asc','desc'])) $direction = 'desc';

        $courses = $query->orderBy($sort, $direction)->paginate(12)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    /**
     * Show the course details.
     */
    public function show(Course $course)
    {
        // increment views? optional
        // $course->increment('views');

        $averageRating = $course->averageRating();
        $reviews = $course->reviews()->with('user')->latest()->get();

        return view('courses.show', compact('course','averageRating','reviews'));
    }

    // Admin / trainer-only create/store/edit/update/destroy methods
    public function create()
    {
        $this->authorize('create', Course::class); // gate/policy optional
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = \Str::slug($data['title']).'-'.uniqid();
        $course = Course::create($data);

        return redirect()->route('courses.show', $course)->with('success','Cours créé.');
    }

    public function edit(Course $course)
    {
        $this->authorize('update', $course);
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $this->authorize('update', $course);
        $course->update($request->validated());
        return redirect()->route('courses.show', $course)->with('success','Cours mis à jour.');
    }

    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);
        $course->delete();
        return redirect()->route('courses.index')->with('success','Cours supprimé.');
    }


}
