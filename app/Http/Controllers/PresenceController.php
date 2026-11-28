<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use Illuminate\Http\Request;

class PresenceController extends Controller
{
    public function appel(){
        $etudiants = auth()->user()->etudiants;

        return view('presences.appel', compact('etudiants'));
    }

    
    public function store(Request $request){
        // 1. Vérifier les données reçues
        $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'presences' => 'required|array',
            'presences.*' => 'required|in:present,absent,retard',
        ]);

        // 2. Parcourir les étudiants et leurs statuts
        foreach ($request->presences as $etudiantId => $statut) {

            // Vérifier que l'étudiant appartient au professeur connecté
            $etudiant = auth()->user()->etudiants()->findOrFail($etudiantId);

            // 3. Enregistrer ou mettre à jour sa présence
            Presence::updateOrCreate(
                [
                    'etudiant_id' => $etudiant->id,
                    'date' => $request->date,
                ],
                [
                    'statut' => $statut,
                ]
            );
        }

        // 4. Retourner sur la fiche d'appel
        return redirect()->route('dashboard');
    }

}
