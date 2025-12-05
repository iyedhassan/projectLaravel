@extends('layouts.app')

@section('title', 'Cours')

@section('content')

<h1 class="text-2xl font-bold mb-4">Liste des cours</h1>

<a href="/courses/create" class="text-blue-600">➕ Ajouter un cours</a>

<ul class="mt-4">
@foreach ($courses as $course)
    <li class="mb-2">
        <a href="/courses/{{ $course->id }}">
            {{ $course->title }} (Diff : {{ $course->difficulty }})
        </a>
    </li>
@endforeach
</ul>

@endsection
