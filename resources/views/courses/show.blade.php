@extends('layouts.app')

@section('title', $course->title)

@section('content')

<h1 class="text-2xl font-bold">{{ $course->title }}</h1>

<p><strong>Catégorie :</strong> {{ $course->category }}</p>
<p><strong>Difficulté :</strong> {{ $course->difficulty }}</p>

<p class="mt-4">{{ $course->description }}</p>

<a href="/courses/{{ $course->id }}/edit" class="text-blue-600">✏ Modifier</a>

<br><br>

<a href="/courses" class="text-gray-600">← Retour</a>

@endsection
