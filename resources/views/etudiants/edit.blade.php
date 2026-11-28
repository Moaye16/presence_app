@extends('layouts.app')

@section('title', 'Modifier un étudiant')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Modifier un étudiant
            </h2>

            <p class="text-gray-500 text-sm mt-1">
                Modifiez les informations de {{ $etudiant->prenom }} {{ $etudiant->nom }}.
            </p>
        </div>

        <form action="{{ url('/update/' . $etudiant->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Matricule -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Matricule
                    </label>

                    <input
                        type="text"
                        name="matricule"
                        value="{{ old('matricule', $etudiant->matricule) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    >

                    @error('matricule')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nom -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Nom
                    </label>

                    <input
                        type="text"
                        name="nom"
                        value="{{ old('nom', $etudiant->nom) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    >

                    @error('nom')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Prénom -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Prénom
                    </label>

                    <input
                        type="text"
                        name="prenom"
                        value="{{ old('prenom', $etudiant->prenom) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    >

                    @error('prenom')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Adresse e-mail
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $etudiant->email) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    >

                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Téléphone -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">
                        Téléphone
                    </label>

                    <input
                        type="text"
                        name="telephone"
                        value="{{ old('telephone', $etudiant->telephone) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    >

                    @error('telephone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <a href="{{ route('dashboard') }}"
                   class="px-5 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100">
                    Annuler
                </a>

                <button
                    type="submit"
                    class="px-5 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    Enregistrer les modifications
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
