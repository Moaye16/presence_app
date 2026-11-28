@extends('layouts.app')

@section('title', 'Détails de l’étudiant')

@section('content')

<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- En-tête -->
        <div class="bg-slate-900 px-8 py-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold">
                        {{ $etudiant->prenom }} {{ $etudiant->nom }}
                    </h2>
                    <p class="text-slate-300 text-sm mt-2">
                        Fiche détaillée de l'étudiant
                    </p>
                </div>
                <div class="bg-white/10 rounded-full p-4">
                    <i class="bi bi-person-fill text-3xl"></i>
                </div>
            </div>
        </div>
        <!-- Informations -->
        <div class="p-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">
                Informations personnelles
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Matricule</p>
                    <p class="font-semibold text-gray-800">
                        {{ $etudiant->matricule }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Nom</p>
                    <p class="font-semibold text-gray-800">
                        {{ $etudiant->nom }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Prénom</p>
                    <p class="font-semibold text-gray-800">
                        {{ $etudiant->prenom }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Adresse e-mail</p>
                    <p class="font-semibold text-gray-800">
                        {{ $etudiant->email ?? 'Non renseignée' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Téléphone</p>
                    <p class="font-semibold text-gray-800">
                        {{ $etudiant->telephone ?? 'Non renseigné' }}
                    </p>
                </div>

            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 mt-10 pt-6 border-t">

                <a href="{{ route('dashboard') }}"
                   class="px-5 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100">
                    Retour
                </a>

                <a href="{{ route('edit', $etudiant->id) }}"
                   class="px-5 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    <i class="bi bi-pencil-square mr-2"></i>
                    Modifier
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
