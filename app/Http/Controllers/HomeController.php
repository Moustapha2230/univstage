<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** Après connexion, chaque rôle arrive dans son espace. */
    public function index()
    {
        return match (auth()->user()->role) {
            'etudiant' => redirect()->route('etudiant.trouver_stage'),
            'entreprise' => redirect()->route('entreprise.offres.index'),
            'enseignant' => redirect()->route('enseignant.rapports.index'),
            'admin' => redirect()->route('admin.dashboard'),
            default => redirect()->route('accueil'),
        };
    }
}
