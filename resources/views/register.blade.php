
@extends('layouts.app')

@section('title', 'Inscription')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4 py-10">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <!-- Titre -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">
                Créer un compte
            </h2>

            <p class="text-gray-500 mt-2">
                Inscrivez-vous pour accéder à votre espace
            </p>
        </div>

        <!-- Formulaire -->
        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Nom -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nom
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Votre nom"
                >

                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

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
                    placeholder="••••••••"
                >

                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirmation -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Confirmer le mot de passe
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Confirmez votre mot de passe"
                >
            </div>

            <!-- Bouton -->
            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200"
            >
                S'inscrire
            </button>

        </form>

        <!-- Lien connexion -->
        <div class="text-center mt-6 text-sm text-gray-600">
            Déjà un compte ?

            <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:text-blue-700">
                Se connecter
            </a>
        </div>

    </div>

</div>

@endsection
