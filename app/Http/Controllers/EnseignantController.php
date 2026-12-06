<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapport;
use App\Notifications\Alerte;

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
        $rapport = Rapport::where('enseignant_email', auth()->user()->email)->findOrFail($id);

        $request->validate([
            'note' => 'required|integer|min:0|max:20',
            'commentaire' => 'nullable|string',
        ]);

        $rapport->update([
            'note' => $request->note,
            'commentaire' => $request->commentaire,
        ]);

        $rapport->etudiant?->notify(new Alerte(
            'Rapport noté',
            'Votre rapport a reçu la note de ' . $request->note . '/20.',
            route('etudiant.rapports'),
            'award',
            'success'
        ));

        return redirect()->route('enseignant.rapports.index')->with('success', 'Rapport noté avec succès.');
    }

    public function telecharger($id)
    {
        return redirect()->route('fichiers.rapport', $id);
    }

    public function profil()
    {
        $enseignant = auth()->user();
        $rapports = Rapport::where('enseignant_email', $enseignant->email);
        $stats = [
            'recus' => (clone $rapports)->count(),
            'notes' => (clone $rapports)->whereNotNull('note')->count(),
            'moyenne' => round((float) (clone $rapports)->whereNotNull('note')->avg('note'), 1),
        ];

        return view('enseignant.profile', compact('enseignant', 'stats'));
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
        'email' => 'required|email|unique:utilisateurs,email,' . auth()->id(),
        'specialite' => 'nullable|string',
        'photo' => self::REGLE_PHOTO,
    ]);

    $enseignant->update($request->only('nom', 'prenom', 'email', 'specialite'));
    $this->enregistrerPhoto($request, $enseignant);

    return redirect()->route('enseignant.profil')->with('success', 'Profil mis à jour avec succès.');
}



}

