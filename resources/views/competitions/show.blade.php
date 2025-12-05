@extends('layouts.app')

@section('title', $competition->name)

@section('content')

<h1 class="text-2xl font-bold">{{ $competition->name }}</h1>

<p><strong>Date :</strong> {{ $competition->date }}</p>
<p><strong>Lieu :</strong> {{ $competition->place }}</p>

<p class="mt-4">{{ $competition->description }}</p>

<a href="/competitions" class="text-gray-600">← Retour</a>

@endsection
