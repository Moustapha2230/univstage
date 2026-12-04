<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offre;

class OffreController extends Controller
{
    public function index()
    {
        $offres = Offre::all();
        return view('offres.index', compact('offres'));
    }

    public function show($id)
    {
        $offre = Offre::findOrFail($id);
        return view('offres.show', compact('offre'));
    }
}
