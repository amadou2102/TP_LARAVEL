<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    /**
     * Affiche la liste des filières (index).
     */
    public function index()
    {
        // Récupère toutes les filières
        $filieres = Filiere::all(); 
        
        // Retourne la vue 'filieres.index'
        return view('filieres.index', compact('filieres'));
    }

    /**
     * Affiche le formulaire de création d'une filière (create).
     */
    public function create()
    {
        return view('filieres.create');
    }

    /**
     * Enregistre une nouvelle filière (store) avec validation.
     */
    public function store(Request $request)
    {
        // 1. Validation : Le nom est requis et doit être unique
        $request->validate([
            'nom' => 'required|unique:filieres|max:255',
        ]);

        // 2. Création
        Filiere::create($request->all());

        // 3. Redirection avec message
        return redirect()->route('filieres.index')
                         ->with('success', 'La filière a été créée avec succès.');
    }

    /**
     * Supprime une filière (destroy), mais l'interdit si des étudiants sont associés.
     */
    public function destroy(Filiere $filiere)
    {
        // Vérification de la contrainte (interdit si étudiants présents) [cite: 18]
        if ($filiere->etudiants()->count() > 0) {
            return redirect()->route('filieres.index')
                             ->with('error', 'Impossible de supprimer cette filière : elle contient des étudiants !');
        }

        // Suppression si la contrainte est respectée
        $filiere->delete();

        return redirect()->route('filieres.index')
                         ->with('success', 'La filière a été supprimée avec succès.');
    }
    
    // Les méthodes show, edit, update sont exclues par la route::resource [cite: 23]
}