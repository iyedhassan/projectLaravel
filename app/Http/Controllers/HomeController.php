<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Competition;
use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->take(5)->get();
        $competitions = Competition::latest()->take(5)->get();
        $articles = Article::latest()->take(5)->get();

        return view('home', compact('courses', 'competitions', 'articles'));
    }
}