<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Filiere;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    /**
     * Affiche la liste des étudiants avec filtres de recherche et pagination (index).
     */
    public function index(Request $request)
    {
        // 1. Démarrage de la requête avec Eager Loading de la filière
        $query = Etudiant::with('filiere');

        // 2. Traitement des filtres de recherche (Bonus Avancé)

        // Filtre par Nom
        if ($request->filled('nom')) {
            $query->where('nom', 'LIKE', '%' . $request->input('nom') . '%');
        }

        // Filtre par Email
        if ($request->filled('email')) {
            $query->where('email', 'LIKE', '%' . $request->input('email') . '%');
        }
        
        // Filtre par Filière (filiere_id)
        if ($request->filled('filiere_id')) {
            $query->where('filiere_id', $request->input('filiere_id'));
        }

        // Filtre par Date de Naissance (intervalle)
        if ($request->filled('date_min')) {
            $query->whereDate('date_naissance', '>=', $request->input('date_min'));
        }
        if ($request->filled('date_max')) {
            $query->whereDate('date_naissance', '<=', $request->input('date_max'));
        }

       
        $etudiants = $query->paginate(10)->withQueryString();

       
        $filieres = Filiere::all(); 

        return view('etudiants.index', compact('etudiants', 'filieres'));
    }

    
    public function create()
    {
        // Récupère toutes les filières pour le menu déroulant
        $filieres = Filiere::all(); 
        
        return view('etudiants.create', compact('filieres'));
    }

    
    public function store(Request $request)
    {
       
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:etudiants|max:255',
            'date_naissance' => 'nullable|date',
            'filiere_id' => 'required|exists:filieres,id', 
        ]);

        // 2. Création
        Etudiant::create($request->all());

        
        return redirect()->route('etudiants.index')
                         ->with('success', 'L\'étudiant a été ajouté avec succès.');
    }

    
    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();

        return redirect()->route('etudiants.index')
                         ->with('success', 'L\'étudiant a été supprimé avec succès.');
    }
    
    
}