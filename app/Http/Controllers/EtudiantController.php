<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function create(Request $request){
        $request->validate([
            'nom'=> 'required|min:3',
            'prenom'=> 'required|min:3',
            'username'=> 'required|min:3',
            'contact'=> 'required|min:3',
            'password'=> 'required|min:3'
        ]);

        //creer new etudiant
        Etudiant::create([
            'nom'=> 'nom',
            'prenom'=> 'prenom',
            'username'=> 'username',
            'contact'=> 'contact',
            'password'=> 'mdp'
        ]);

        return redirect('/register')->with('success', 'User enregistre');
    }
}
