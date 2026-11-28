 @extends('layouts.app')

@section('title', 'Faire l’appel')

@section('content')

<div class="max-w-5xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">Faire l'appel</h1>

    <form action="{{ route('store_presence') }}" method="POST">
        @csrf

        <!-- Date de l'appel -->
        <div class="mb-6">
            <label for="date" class="block mb-2 font-medium">
                Date de l'appel
            </label>

            <input
                type="date"
                name="date"
                id="date"
                value="{{ date('Y-m-d') }}"
                required
                class="border rounded-lg p-2"
            >
        </div>

        <!-- Liste des étudiants -->
        <div class="bg-white rounded-lg shadow overflow-hidden">

            <table class="w-full text-left">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-4">Matricule</th>
                        <th class="p-4">Nom</th>
                        <th class="p-4">Prénom</th>
                        <th class="p-4">Statut</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($etudiants as $etudiant)

                        <tr class="border-t">

                            <td class="p-4">{{ $etudiant->matricule }}</td>

                            <td class="p-4">{{ $etudiant->nom }}</td>

                            <td class="p-4">{{ $etudiant->prenom }}</td>

                            <td class="p-4">

                                <select
                                    name="presences[{{ $etudiant->id }}]"
                                    required
                                    class="border rounded-lg p-2"
                                >
                                    <option value="present">Présent</option>
                                    <option value="absent">Absent</option>
                                    <option value="retard">Retard</option>
                                </select>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="flex items-center justify-end gap-3 mt-8">
            <a href="{{ route('dashboard') }}"class="px-5 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100">
                Annuler
            </a>

            <button type="submit" class="px-5 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                Enregistrer l'étudiant
            </button>
        </div>

    </form>

</div>

@endsection