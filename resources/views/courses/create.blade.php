@extends('layouts.app')

@section('title', 'Créer un cours')

@section('content')

<h1 class="text-xl font-bold">Créer un cours</h1>

<form method="POST" action="/courses">
    @csrf

    <label>Titre</label>
    <input type="text" name="title" class="border p-2 w-full">

    <label>Catégorie</label>
    <input type="text" name="category" class="border p-2 w-full">

    <label>Difficulté</label>
    <input type="number" name="difficulty" min="1" max="10" class="border p-2 w-full">

    <label>Description</label>
    <textarea name="description" class="border p-2 w-full"></textarea>

    <button class="bg-blue-500 text-white px-4 py-2 mt-4">Créer</button>
</form>

@endsection
