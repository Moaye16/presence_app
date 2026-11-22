<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
</head>
<body>

@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

    <h2>Bienvenue dans votre espace</h2>

    <p>Vous êtes connecté !</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">Se déconnecter</button>
    </form>

@endsection

</body>
</html>
