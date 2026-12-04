<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class InscriptionController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:utilisateurs',
            'password' => 'required|string|confirmed',
            'role' => 'required|in:etudiant,enseignant,entreprise',
            'niveau_etude' => 'nullable|string',
            'specialite' => 'nullable|string',
            'etablissement' => 'nullable|string',
            'domaine_travail' => 'nullable|string',
            'adresse' => 'nullable|string',
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = Utilisateur::create($data);

        auth()->login($user);

        switch ($user->role) {
            case 'etudiant':
                return redirect()->route('etudiant.profil');
            case 'enseignant':
                return redirect()->route('enseignant.rapports.index');
            case 'entreprise':
                return redirect()->route('entreprise.offres.index');
            default:
                return redirect()->route('accueil');
        }

    }
}
