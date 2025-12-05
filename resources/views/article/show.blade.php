@extends('layouts.app')

@section('title', $article->title)

@section('content')

<h1 class="text-2xl font-bold">{{ $article->title }}</h1>

<p><strong>Catégorie :</strong> {{ $article->category }}</p>

<p class="mt-4">{{ $article->content }}</p>

<a href="/articles" class="text-gray-600">← Retour</a>

@endsection
