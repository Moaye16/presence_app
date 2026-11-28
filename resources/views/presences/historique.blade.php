 @extends('layouts.app')

@section('title', 'Historique des présences')

@section('content')

<div class="max-w-5xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">Historique des présences</h1>

    <!-- Formulaire de recherche -->
    <form action="{{ route('historique') }}" method="GET" class="mb-6">

        <label for="date" class="block mb-2 font-medium">
            Choisir une date
        </label>

        <input
            type="date"
            name="date"
            id="date"
            value="{{ request('date') }}"
            required
            class="border rounded-lg p-2"
        >

        <button
            type="submit"
            class="bg-blue-600 text-white px-5 py-2 rounded-lg"
        >
            Rechercher
        </button>

    </form>

    <!-- Tableau des résultats -->
    @if(request()->filled('date'))

        @if($presences->count() > 0)

            <table class="w-full bg-white shadow rounded-lg text-left">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-4">Matricule</th>
                        <th class="p-4">Nom</th>
                        <th class="p-4">Prénom</th>
                        <th class="p-4">Statut</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($presences as $presence)

                        <tr class="border-t">
                            <td class="p-4">{{ $presence->etudiant->matricule }}</td>
                            <td class="p-4">{{ $presence->etudiant->nom }}</td>
                            <td class="p-4">{{ $presence->etudiant->prenom }}</td>
                            <td class="p-4">{{ $presence->statut }}</td>
                        </tr>

                    @endforeach
                </tbody>

            </table>
        @else
            <p class="text-gray-500">
                Aucune présence enregistrée pour cette date.
            </p>
        @endif
    @endif

    <div class="flex items-center justify-end gap-3 mt-8">
            <a href="{{ route('dashboard') }}"class="px-5 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100">
                Retour
            </a>
    </div>
</div>

@endsection