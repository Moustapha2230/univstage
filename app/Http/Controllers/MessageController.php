<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Utilisateur;
use Auth;

class MessageController extends Controller
{
    public function index()
{
    $userId = auth()->id();

    // Regrouper toutes les conversations
    $conversations = Message::where('expediteur_id', $userId)
        ->orWhere('destinataire_id', $userId)
        ->with(['expediteur', 'destinataire'])
        ->latest()
        ->get()
        ->groupBy(function ($message) use ($userId) {
            return $message->expediteur_id === $userId ? $message->destinataire_id : $message->expediteur_id;
        });

    return view('messagerie.index', compact('conversations'));
}

public function create()
{
    return view('messagerie.create');
}

public function envoyerDepuisNouveau(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:utilisateurs,email',
        'contenu' => 'required|string|max:1000',
    ]);

    $expediteurId = auth()->id();
    $destinataire = Utilisateur::where('email', $request->email)->firstOrFail();

    Message::create([
        'expediteur_id' => $expediteurId,
        'destinataire_id' => $destinataire->id,
        'contenu' => $request->contenu,
    ]);

    return redirect()->route('messagerie.index')->with('success', 'Message envoyé avec succès.');
}


public function conversation($id)
{
    $userId = auth()->id();
    $destinataire = Utilisateur::findOrFail($id);

    $messages = Message::where(function ($query) use ($userId, $id) {
        $query->where('expediteur_id', $userId)->where('destinataire_id', $id);
    })->orWhere(function ($query) use ($userId, $id) {
        $query->where('expediteur_id', $id)->where('destinataire_id', $userId);
    })->orderBy('created_at')->get();

    return view('messagerie.conversation', compact('messages', 'destinataire'));
}


public function envoyer(Request $request, $id)
{
    $request->validate([
        'contenu' => 'required|string|max:1000',
    ]);

    Message::create([
        'expediteur_id' => auth()->id(),
        'destinataire_id' => $id, // directement l’ID du destinataire
        'contenu' => $request->contenu,
    ]);

    return redirect()->back()->with('success', 'Message envoyé');
}




}





