
@extends('layouts.app')

@section('title', 'Connexion')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4 py-10">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <!-- Titre -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">
                Bienvenue !
            </h2>

            <p class="text-gray-500 mt-2">
                Connectez-vous à votre espace
            </p>
        </div>

        <!-- Formulaire -->
        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="exemple@email.com"
                >

                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mot de passe -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Mot de passe
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Votre mot de passe"
                >

                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bouton -->
            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200"
            >
                Se connecter
            </button>

        </form>

        <!-- Lien inscription -->
        <div class="text-center mt-6 text-sm text-gray-600">
            Pas encore de compte ?

            <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:text-blue-700">
                Créer un compte
            </a>
        </div>

    </div>

</div>

@endsection
