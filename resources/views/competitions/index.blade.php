@extends('layouts.app')

@section('title', 'Compétitions')

@section('content')

<h1 class="text-2xl font-bold mb-4">Liste des compétitions</h1>

<ul>
@foreach ($competitions as $c)
    <li>
        <a href="/competitions/{{ $c->id }}">
            {{ $c->name }} — {{ $c->date }}
        </a>
    </li>
@endforeach
</ul>

@endsection
