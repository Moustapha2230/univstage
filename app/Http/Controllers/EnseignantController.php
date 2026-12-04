<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapport;

class EnseignantController extends Controller
{
    public function index()
{
    $enseignant = auth()->user();

    $rapports = Rapport::with('etudiant')
                ->where('enseignant_email', $enseignant->email)
                ->latest()
                ->get();

    return view('enseignant.index', compact('rapports'));
}


    public function noter(Request $request, $id)
    {
        $rapport = Rapport::findOrFail($id);

        $request->validate([
            'note' => 'required|integer|min:0|max:20',
            'commentaire' => 'nullable|string',
        ]);

        $rapport->update([
            'note' => $request->note,
            'commentaire' => $request->commentaire,
        ]);

        return redirect()->route('enseignant.rapports.index')->with('success', 'Rapport noté avec succès.');
    }

    public function telecharger($id)
    {
        $rapport = Rapport::findOrFail($id);

        return response()->download(storage_path('app/public/' . $rapport->fichier));
    }

    public function profil()
    {
        $enseignant = auth()->user();
        return view('enseignant\profile', compact('enseignant'));
    }

    public function editProfil()
{
    $enseignant = auth()->user();
    return view('enseignant.edit_profil', compact('enseignant'));
}

public function updateProfil(Request $request)
{
    $enseignant = auth()->user();

    $request->validate([
        'nom' => 'required|string',
        'prenom' => 'required|string',
        'email' => 'required|email',
        'specialite' => 'nullable|string',
    ]);

    $enseignant->update($request->only('nom', 'prenom', 'email', 'specialite'));

    return redirect()->route('enseignant.profil')->with('success', 'Profil mis à jour avec succès.');
}



}

