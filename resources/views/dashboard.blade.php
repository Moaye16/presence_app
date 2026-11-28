@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

    <!-- BIENVENUE -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold">
            Bienvenue {{ auth()->user()->name }}
        </h2>

        <p class="text-gray-500 mt-1">
            Gérez vos étudiants depuis votre espace personnel.
        </p>
    </div>

    <!-- STATISTIQUES -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-gray-500 text-sm">Total étudiants</p>
            <h3 class="text-3xl font-bold mt-2">
                {{ $etudiants->count() }}
            </h3>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-gray-500 text-sm">Étudiants enregistrés</p>
            <h3 class="text-3xl font-bold mt-2">
                {{ $etudiants->count() }}
            </h3>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-gray-500 text-sm">Espace professeur</p>
            <h3 class="text-lg font-bold mt-2">Actif</h3>
        </div>

    </div>

    <!-- LISTE DES ETUDIANTS -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">

        <div class="flex justify-between items-center p-6 border-b">

            <h3 class="text-lg font-bold">
                Liste des étudiants
            </h3>

            <a href="{{ route('creer') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                <i class="bi bi-plus-lg mr-1"></i>
                Ajouter
            </a>

            <a href="{{ route('appel') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                <i class="bi bi-plus-lg mr-1"></i>
                Faire l'appel
            </a>

            <a href="{{ route('historique') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                <i class="bi bi-plus-lg mr-1"></i>
                Historique
            </a>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left" border="1">
                <thead class="bg-gray-50 text-gray-500 text-sm">
                    <tr>
                        <th class="px-6 py-4">Matricule</th>
                        <th class="px-6 py-4">Nom</th>
                        <th class="px-6 py-4">Prénom</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse ($etudiants as $etudiant)

                        <tr>
                            <td class="px-6 py-4">
                                {{ $etudiant->matricule }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $etudiant->nom }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $etudiant->prenom }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $etudiant->email ?? 'Non renseigné' }}
                            </td>

                            <td class="px-6 py-4">
                                <a href="{{ route('show', $etudiant->id) }}"
                                class="text-blue-600 mr-3">
                                    Voir
                                </a>

                                <a href="{{ route('edit', $etudiant->id) }}"
                                class="text-green-600 mr-3">
                                    Modifier
                                </a>

                                <form action="{{ route('destroy', $etudiant->id) }}"
                                    method="POST"class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button style="cursor: pointer" type="submit"onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?')"
                                            class="text-red-600">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="text-center py-10 text-gray-500">
                                Aucun étudiant enregistré pour le moment.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
