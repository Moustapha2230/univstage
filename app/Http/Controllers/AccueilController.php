<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offre;
use App\Models\Utilisateur;

class AccueilController extends Controller
{
    public function index()
    {
        $offres = Offre::latest()->take(8)->get();
        $entreprises = Utilisateur::where('role', 'entreprise')->get();

        return view('welcome', compact('offres', 'entreprises'));
    }
}









