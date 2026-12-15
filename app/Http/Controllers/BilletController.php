<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Billet;
use Illuminate\Support\Str;

class BilletController extends Controller
{
    // Afficher le formulaire
    public function index()
    {
        return view('billets.formulaire');
    }

    // Générer un billet
    public function generer(Request $request)
    {
        $request->validate([
            'nom_participant' => 'required|string|max:255',
            'nom_evenement' => 'required|string|max:255',
            'date_evenement' => 'required|date',
            'lieu' => 'required|string|max:255',
        ]);

        $billet = Billet::create([
            'nom_participant' => $request->nom_participant,
            'nom_evenement' => $request->nom_evenement,
            'date_evenement' => $request->date_evenement,
            'lieu' => $request->lieu,
            'numero_billet' => 'EVT-' . strtoupper(Str::random(8)),
        ]);

        return view('billets.resultat', compact('billet'));
    }
}