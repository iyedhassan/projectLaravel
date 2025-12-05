@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<h1 class="text-2xl font-bold mb-4">Dashboard Administrateur</h1>

<p>Total utilisateurs : {{ $users }}</p>
<p>Total cours : {{ $courses }}</p>
<p>Total compétitions : {{ $competitions }}</p>
<p>Total articles : {{ $articles }}</p>

<hr class="my-4">

<h2 class="text-xl mb-2">Actions rapides</h2>
<ul>
    <li><a href="/admin/courses">Gérer les cours</a></li>
    <li><a href="/admin/competitions">Gérer les compétitions</a></li>
    <li><a href="/admin/articles">Gérer les ressources</a></li>
</ul>

@endsection
