<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    
@extends('layouts.app')

@section('title', 'Inscription')

@section('content')

<h2>Créer un compte</h2>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <label>Nom</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Mot de passe</label>
        <input type="password" name="password" required>

        <label>Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">S'inscrire</button>
    </form>

    <p>Déjà un compte ?</p>
    <a href="{{ route('login') }}">Se connecter</a>

@endsection

</body>
</html>