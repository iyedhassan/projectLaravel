<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Course;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
   public function __construct()
    {
        $this->middleware('auth');
    }

    public function toggle(Course $course)
    {
        $user = auth()->user();
        $fav = Favorite::where('user_id', $user->id)->where('course_id', $course->id)->first();

        if ($fav) {
            $fav->delete();
            return back()->with('success', 'Retiré des favoris.');
        } else {
            Favorite::create(['user_id'=>$user->id,'course_id'=>$course->id]);
            return back()->with('success', 'Ajouté aux favoris.');
        }
    }
}
