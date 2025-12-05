@extends('layouts.app')

@section('title', 'Modifier le cours')

@section('content')

<h1 class="text-xl font-bold">Modifier le cours</h1>

<form method="POST" action="/courses/{{ $course->id }}">
    @csrf
    @method('PUT')

    <label>Titre</label>
    <input type="text" name="title" value="{{ $course->title }}" class="border p-2 w-full">

    <label>Catégorie</label>
    <input type="text" name="category" value="{{ $course->category }}" class="border p-2 w-full">

    <label>Difficulté</label>
    <input type="number" name="difficulty" value="{{ $course->difficulty }}" min="1" max="10" class="border p-2 w-full">

    <label>Description</label>
    <textarea name="description" class="border p-2 w-full">{{ $course->description }}</textarea>

    <button class="bg-green-500 text-white px-4 py-2 mt-4">Mettre à jour</button>
</form>

@endsection
