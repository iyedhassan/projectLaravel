@extends('layouts.app')

@section('title', 'Articles')

@section('content')

<h1 class="text-2xl font-bold mb-4">Ressources & Articles</h1>

<ul>
@foreach ($articles as $a)
    <li>
        <a href="/articles/{{ $a->id }}">{{ $a->title }}</a>
    </li>
@endforeach
</ul>

@endsection
