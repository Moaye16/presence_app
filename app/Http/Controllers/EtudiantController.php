<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EtudiantController extends Controller
{
    // 1. Afficher la liste des étudiants
    public function index()
    {
        $etudiants = auth()->user()->etudiants;

        return view('etudiants.index', compact('etudiants'));
    }

    // Tableau de bord (gestion)
    public function dashboard()
    {
        $etudiants = auth()->user()->etudiants()->orderByRaw("LOWER(nom) COLLATE NOCASE ASC")->orderByRaw("LOWER(prenom) COLLATE NOCASE ASC")->get();

        return view('dashboard', compact('etudiants'));
    }

    // 2. Afficher le formulaire d'ajout
    public function create()
    {
        return view('etudiants.create');
    }

    // 3. Enregistrer un nouvel étudiant
    public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|unique:etudiants,matricule',
            'nom' => 'required|min:3',
            'prenom' => 'required|min:3',
            'email' => 'nullable|email',
            'telephone' => 'nullable|string'
        ]);

        auth()->user()->etudiants()->create($validated);

        return redirect()->route('dashboard')->with('success', 'Étudiant enregistré avec succès');
    }

    // 4. Afficher les détails d'un étudiant
    public function show(string $id)
    {
        $etudiant = auth()->user()->etudiants()->findOrFail($id);

        return view('etudiants.show', compact('etudiant'));
    }

    // 5. Afficher le formulaire de modification
    public function edit(string $id)
    {
        $etudiant = auth()->user()->etudiants()->findOrFail($id);

        return view('etudiants.edit', compact('etudiant'));
    }

    // 6. Enregistrer les modifications
    public function update(Request $request, string $id)
    {
        $etudiant = auth()->user()->etudiants()->findOrFail($id);

        $validated = $request->validate([
            'matricule' => [
                'required',
                Rule::unique('etudiants', 'matricule')->ignore($etudiant->id),
            ],
            'nom' => 'required|min:3',
            'prenom' => 'required|min:3',
            'email' => 'nullable|email',
            'telephone' => 'nullable|string',
        ]);

        $etudiant->update($validated);

        return redirect()->route('dashboard')->with('success', 'Étudiant modifié avec succès');
    }

    // 7. Supprimer un étudiant
    public function destroy(string $id)
    {
        $etudiant = auth()->user()->etudiants()->findOrFail($id);

        $etudiant->delete();

        return redirect()->route('dashboard')->with('success', 'Étudiant supprimé avec succès');
    }
}
