@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

<h1 class="text-2xl font-bold mb-4">Bienvenue au CPC Club</h1>

<p>Développez vos compétences en algorithmique et competitive programming.</p>

<h2 class="text-xl mt-6 mb-2">Derniers cours</h2>
<ul>
@foreach($courses as $course)
    <li><a href="/courses/{{ $course->id }}">{{ $course->title }}</a></li>
@endforeach
</ul>

<h2 class="text-xl mt-6 mb-2">Compétitions à venir</h2>
<ul>
@foreach($competitions as $c)
    <li><a href="/competitions/{{ $c->id }}">{{ $c->name }}</a></li>
@endforeach
</ul>

<h2 class="text-xl mt-6 mb-2">Ressources récentes</h2>
<ul>
@foreach($articles as $a)
    <li><a href="/articles/{{ $a->id }}">{{ $a->title }}</a></li>
@endforeach
</ul>

@endsection
