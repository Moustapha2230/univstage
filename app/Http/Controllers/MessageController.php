<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Utilisateur;
use App\Notifications\Alerte;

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

    $nonLus = Message::where('destinataire_id', $userId)->whereNull('lu_at')
        ->selectRaw('expediteur_id, count(*) as total')->groupBy('expediteur_id')->pluck('total', 'expediteur_id');

    return view('messagerie.index', compact('conversations', 'nonLus'));
}

public function create()
{
    // Contacts proposés : tous les comptes sauf soi-même et les administrateurs.
    $contacts = Utilisateur::where('id', '!=', auth()->id())
        ->where('role', '!=', 'admin')
        ->orderBy('role')->orderBy('nom')
        ->get(['id', 'nom', 'prenom', 'email', 'role']);

    return view('messagerie.create', compact('contacts'));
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

    $this->notifier($destinataire);

    return redirect()->route('messagerie.index')->with('success', __('Message envoyé avec succès.'));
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

    // Les messages reçus de cette personne sont maintenant lus.
    Message::where('expediteur_id', $id)->where('destinataire_id', $userId)->whereNull('lu_at')
        ->update(['lu_at' => now()]);

    return view('messagerie.conversation', compact('messages', 'destinataire'));
}


public function envoyer(Request $request, $id)
{
    $request->validate([
        'contenu' => 'required|string|max:1000',
    ]);

    $destinataire = Utilisateur::findOrFail($id);

    Message::create([
        'expediteur_id' => auth()->id(),
        'destinataire_id' => $destinataire->id,
        'contenu' => $request->contenu,
    ]);

    $this->notifier($destinataire);

    return redirect()->back()->with('success', __('Message envoyé'));
}

private function notifier(Utilisateur $destinataire): void
{
    $destinataire->notify(new Alerte(
        'Nouveau message',
        ':nom vous a écrit.',
        route('messagerie.conversation', auth()->id()),
        'chat-dots',
        'primary',
        ['nom' => auth()->user()->nom_affiche]
    ));
}
}
