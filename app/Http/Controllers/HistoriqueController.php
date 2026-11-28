<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use Illuminate\Http\Request;

class HistoriqueController extends Controller
{
    public function index(Request $request){
        $presences = [];

        if ($request->filled('date')) {
            $presences = Presence::with('etudiant')->where('date', $request->date)->whereHas('etudiant', function ($query) {
                $query->where('user_id', auth()->id());
            })->get();
        }
        return view('presences.historique', compact('presences'));
    }
}
