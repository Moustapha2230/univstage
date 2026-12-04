<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\EntrepriseController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\InscriptionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


// Page d'accueil
Route::get('/', [AccueilController::class, 'index'])->name('accueil');

// Authentification
Auth::routes(['register' => false]);
Route::get('/register', [InscriptionController::class, 'showForm'])->name('register');
Route::post('/register', [InscriptionController::class, 'register'])->name('inscription');


// Home après connexion
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Espace Admin
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class);

    Route::get('/utilisateurs', [AdminController::class, 'listeUtilisateurs'])->name('utilisateurs');
    Route::delete('/utilisateur/{id}', [AdminController::class, 'supprimerUtilisateur'])->name('utilisateur.supprimer');
    Route::get('/offres', [AdminController::class, 'listeOffres'])->name('offres');

    Route::get('/utilisateur/create', [AdminController::class, 'create'])->name('utilisateur.create');
    Route::post('/utilisateur/store', [AdminController::class, 'store'])->name('utilisateur.store');
    Route::get('/utilisateur/{id}/edit', [AdminController::class, 'edit'])->name('utilisateur.edit');
    Route::put('/utilisateur/{id}/update', [AdminController::class, 'update'])->name('utilisateur.update');

    // Statistiques
    Route::get('/stats/taux-candidatures', [AdminController::class, 'tauxCandidaturesParOffre'])->name('stats.taux_candidatures');
    Route::get('/stats/globales', [AdminController::class, 'statistiques'])->name('stats.globales');
});

Route::view('/admin/login', 'admin.login')->name('admin.login');

Route::post('/admin/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            Auth::logout();
            return redirect()->route('admin.login')->with('error', 'Accès non autorisé.');
        }
    }

    return redirect()->route('admin.login')->with('error', 'Identifiants invalides.');
})->name('admin.authenticate');

// Route logout admin (POST)
Route::post('/admin/logout', function () {
    Auth::logout();
    return redirect()->route('admin.login');
})->name('admin.logout');






// Espace Étudiant
Route::middleware(['auth', 'role:etudiant'])->prefix('etudiant')->name('etudiant.')->group(function () {
    Route::get('/offres/{id}', [OffreController::class, 'show'])->name('offres.show');
    Route::get('/trouver-stage', [EtudiantController::class, 'trouverStage'])->name('trouver_stage');

    // Cette route POST permet d'enregistrer la candidature
    Route::post('/candidature', [CandidatureController::class, 'store'])->name('candidature.envoyer');

    // Cette route permet d'afficher les candidatures de l'étudiant
    Route::get('/mes-candidatures', [CandidatureController::class, 'mesCandidatures'])->name('candidatures');

    // Pour soumettre un rapport PDF
    Route::get('/rapport', [EtudiantController::class, 'formRapport'])->name('rapport');
    Route::post('/rapport', [EtudiantController::class, 'enregistrerRapport'])->name('rapport.envoyer');

    // 🔥 Cette route permet à l'étudiant de voir ses rapports notés
    Route::get('/mes-rapports', [EtudiantController::class, 'mesRapports'])->name('rapports');

    // Profil
    Route::get('/profil/edit', [EtudiantController::class, 'editProfil'])->name('profil.edit');
    Route::put('/profil/update', [EtudiantController::class, 'updateProfil'])->name('profil.update');
    Route::put('/motdepasse/update', [EtudiantController::class, 'updateMotDePasse'])->name('motdepasse.update');
Route::get('/profil', [EtudiantController::class, 'monProfil'])->name('profil');

});









// Espace Entreprise

Route::middleware(['auth', 'role:entreprise'])->prefix('entreprise')->name('entreprise.')->group(function () {

    //  Offres
    Route::get('offres', [EntrepriseController::class, 'index'])->name('offres.index');
    Route::get('offres/create', [EntrepriseController::class, 'create'])->name('offres.create');
    Route::post('offres', [EntrepriseController::class, 'store'])->name('offres.store');
    Route::get('offres/{id}/edit', [EntrepriseController::class, 'edit'])->name('offres.edit');
    Route::put('offres/{id}', [EntrepriseController::class, 'update'])->name('offres.update');
    Route::delete('offres/{id}', [EntrepriseController::class, 'destroy'])->name('offres.destroy');

    //  Profil
    Route::get('profil', [EntrepriseController::class, 'profil'])->name('profil');
    Route::get('profil/edit', [EntrepriseController::class, 'editProfil'])->name('profil.edit');
    Route::put('profil/update', [EntrepriseController::class, 'updateProfil'])->name('profil.update');

    //  Candidatures
    Route::get('candidatures', [EntrepriseController::class, 'candidatures'])->name('candidatures'); // GLOBAL
    Route::get('candidatures/{offre}', [EntrepriseController::class, 'candidaturesRecues'])->name('candidatures.recues'); // PAR OFFRE
    Route::post('candidature/{id}/action', [EntrepriseController::class, 'actionCandidature'])->name('candidature.action'); // ACTION

});



// Espace Enseignant
Route::prefix('enseignant')->middleware('auth')->group(function () {
    Route::get('rapports', [EnseignantController::class, 'index'])->name('enseignant.rapports.index');
    Route::get('rapports/{id}/telecharger', [EnseignantController::class, 'telecharger'])->name('enseignant.rapports.telecharger');
    Route::post('rapports/{id}/noter', [EnseignantController::class, 'noter'])->name('enseignant.rapports.noter');

    Route::middleware(['auth', 'role:enseignant'])->prefix('enseignant')->name('enseignant.')->group(function () {
        Route::get('profil', [EnseignantController::class, 'profil'])->name('profil');
        Route::get('profil/edit', [EnseignantController::class, 'editProfil'])->name('profil.edit');
        Route::put('profil', [EnseignantController::class, 'updateProfil'])->name('profil.update');
    });
});


// Offres visibles publiquement
Route::get('/offres', [OffreController::class, 'index'])->name('offres.index');
Route::get('/offres/{id}', [OffreController::class, 'show'])->name('offres.show');

// 💬 Messagerie (utilisateur connecté)
Route::middleware(['auth'])->prefix('messagerie')->name('messagerie.')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('index');
    Route::get('/nouveau', [MessageController::class, 'create'])->name('create');
    Route::post('/nouveau/envoyer', [MessageController::class, 'envoyerDepuisNouveau'])->name('nouveau.envoyer');

    Route::post('/conversation/{id}/envoyer', [MessageController::class, 'envoyer'])->name('messages.envoyer');
    Route::get('/conversation/{id}', [MessageController::class, 'conversation'])->name('conversation');


});












