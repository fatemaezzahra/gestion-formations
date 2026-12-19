<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    // Afficher la liste des formations
    
    public function index(Request $request)
    {
        $recherche = $request->input('recherche');
        
        $formations = Formation::query()
           ->when($recherche, function ($query, $recherche) {
               $query->where('nom', 'like', "%{$recherche}%");
            })
           ->latest()
           ->paginate(5)
           ->withQueryString();

        return view('formations.index', compact('formations', 'recherche'));
    }


    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('formations.create');
    }

    // Enregistrer une nouvelle formation
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'date_debut' => 'required|date',
            'duree_heures' => 'required|integer|min:1',
            'prix' => 'required|numeric|min:0',
            'statut' => 'required|in:Planifiée,En cours,Terminée'
        ]);

        Formation::create($donnees);

        return redirect()->route('formations.index')
            ->with('success', 'Formation ajoutée avec succès.');
    }

    // Afficher les détails d'une formation
    public function show(Formation $formation)
    {
        return view('formations.show', compact('formation'));
    }

    // Afficher le formulaire de modification
    public function edit(Formation $formation)
    {
        return view('formations.edit', compact('formation'));
    }

    // Modifier une formation
    public function update(Request $request, Formation $formation)
    {
        $donnees = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'date_debut' => 'required|date',
            'duree_heures' => 'required|integer|min:1',
            'prix' => 'required|numeric|min:0',
            'statut' => 'required|in:Planifiée,En cours,Terminée'
        ]);

        $formation->update($donnees);

        return redirect()->route('formations.index')
            ->with('success', 'Formation modifiée avec succès.');
    }

    // Supprimer une formation
    public function destroy(Formation $formation)
    {
        $formation->delete();

        return redirect()->route('formations.index')
            ->with('success', 'Formation supprimée avec succès.');
    }
}