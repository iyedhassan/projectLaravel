<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'CPC Club')</title>

    <!-- Breeze CSS (si Breeze installé) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900">

    <!-- Navbar simple -->
    <nav class="bg-white shadow p-4 flex gap-4">
        <a href="/" class="font-bold">CPC Club</a>
        <a href="/courses">Cours</a>
        <a href="/competitions">Compétitions</a>
        <a href="/articles">Ressources</a>

        <div class="ml-auto">
            @auth
                <a href="/profile">Mon Profil</a>
            @else
                <a href="/login">Connexion</a>
                <a href="/register">Inscription</a>
            @endauth
        </div>
    </nav>

    <div class="container mx-auto p-6">
        @yield('content')
    </div>

</body>
</html>
