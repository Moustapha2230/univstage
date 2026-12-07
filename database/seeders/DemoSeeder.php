<?php

namespace Database\Seeders;

use App\Models\Candidature;
use App\Models\Message;
use App\Models\Offre;
use App\Models\Utilisateur;
use App\Notifications\Alerte;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Données de démonstration, situées en Mauritanie.
 * Entreprises, personnes et numéros sont fictifs (numéros en 2x 00 00 xx).
 * Lancer avec : php artisan db:seed --class=DemoSeeder
 * Tous les comptes ont le mot de passe « password ».
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $mdp = Hash::make('password');

        $entreprises = collect([
            ['Chinguetti Digital', 'Informatique', 'Nouakchott'],
            ['Sahel Data Lab', 'IA & Data Science', 'Nouakchott'],
            ['Atlantique Com & Marketing', 'Marketing', 'Nouakchott'],
            ['Dunes BTP Ingénierie', 'Génie Civil', 'Nouadhibou'],
            ['Oasis Finance Conseil', 'Finance', 'Nouakchott'],
            ['Adrar Design Studio', 'Design', 'Atar'],
            ['TransSahel Logistique', 'Logistique', 'Nouadhibou'],
            ['Tiris Électronique', 'Électronique', 'Zouérate'],
        ])->map(fn ($e, $i) => Utilisateur::create([
            'nom' => $e[0],
            'prenom' => 'Service RH',
            'email' => 'rh' . ($i + 1) . '@demo-entreprise.test',
            'password' => $mdp,
            'role' => 'entreprise',
            'domaine_travail' => $e[1],
            'adresse' => $e[2],
            'telephone' => '2' . ($i + 1) . '0000' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
        ]));

        Utilisateur::create([
            'nom' => 'Admin', 'prenom' => 'Super', 'email' => 'admin@demo.test',
            'password' => $mdp, 'role' => 'admin',
        ]);

        $etudiants = collect([
            ['Ould Ahmed', 'Mohamed Lemine', 'Informatique'],
            ['Mint Sidi', 'Aïchetou', 'IA & Data Science'],
            ['Ould Cheikh', 'Sidi Mohamed', 'Finance'],
            ['Mint Mohamed', 'Mariem', 'Marketing'],
            ['Ba', 'Oumar', 'Génie Civil'],
        ])->map(fn ($e, $i) => Utilisateur::create([
            'nom' => $e[0], 'prenom' => $e[1],
            'email' => $i === 0 ? 'etudiant@demo.test' : 'etudiant' . ($i + 1) . '@demo.test',
            'password' => $mdp, 'role' => 'etudiant',
            'niveau_etude' => ['Licence 3', 'Master 1', 'Cycle ingénieur 2'][$i % 3],
            'specialite' => $e[2],
            'telephone' => $i === 0 ? '30000011' : null,
        ]));

        $catalogue = [
            'Informatique' => ['Développeur Full Stack Laravel / Vue', 'Stage DevOps & Cloud', 'Développeur mobile Flutter'],
            'IA & Data Science' => ['Data Analyst junior', 'Stage PFE : vision par ordinateur', 'Ingénieur Machine Learning'],
            'Marketing' => ['Chargé de marketing digital', 'Community manager', 'Assistant growth marketing'],
            'Génie Civil' => ['Assistant conducteur de travaux', 'Stage bureau d\'études béton armé'],
            'Finance' => ['Analyste financier', 'Stage audit et contrôle de gestion'],
            'Design' => ['UI/UX Designer', 'Graphiste motion design'],
            'Logistique' => ['Assistant logistique portuaire', 'Stage optimisation des tournées'],
            'Électronique' => ['Technicien maintenance électronique (mines)', 'Stage IoT et capteurs'],
        ];

        $offres = collect();
        foreach ($entreprises as $entreprise) {
            foreach ($catalogue[$entreprise->domaine_travail] as $j => $titre) {
                $debut = now()->addWeeks(2 + $j * 3)->startOfMonth();
                $offres->push(Offre::create([
                    'entreprise_id' => $entreprise->id,
                    'titre' => $titre,
                    'specialite' => $entreprise->domaine_travail,
                    'lieu' => $entreprise->adresse,
                    'date_debut' => $debut,
                    'date_fin' => (clone $debut)->addMonths([1, 3, 6][$j % 3]),
                    'description' => "Rejoignez {$entreprise->nom} pour un stage « {$titre} ».\n\n"
                        . "Missions :\n- Participer aux projets de l'équipe dès la première semaine\n"
                        . "- Travailler avec un tuteur dédié et des outils modernes\n- Présenter vos résultats en fin de stage\n\n"
                        . "Profil recherché : étudiant(e) motivé(e), curieux(se) et autonome, en {$entreprise->domaine_travail}.",
                ]));
            }
        }

        // Quelques candidatures, favoris, messages pour l'étudiant de démo.
        $etudiant = $etudiants->first();
        $statuts = ['en attente', 'entretien', 'valider', 'refuser'];
        foreach ($offres->take(4) as $i => $offre) {
            Candidature::create([
                'etudiant_id' => $etudiant->id, 'offre_id' => $offre->id,
                'lettre_motivation' => 'Votre offre correspond exactement à mon projet professionnel.',
                'cv' => 'cv/demo.pdf', 'statut' => $statuts[$i],
            ]);
        }
        foreach ($etudiants->skip(1) as $i => $autre) {
            Candidature::create([
                'etudiant_id' => $autre->id, 'offre_id' => $offres[0]->id,
                'lettre_motivation' => 'Je souhaite mettre mes compétences au service de votre équipe.',
                'cv' => 'cv/demo.pdf', 'statut' => 'en attente',
            ]);
        }
        $etudiant->favoris()->attach($offres->slice(4, 3)->pluck('id'));

        Message::create(['expediteur_id' => $entreprises[0]->id, 'destinataire_id' => $etudiant->id,
            'contenu' => 'Bonjour Mohamed Lemine, votre profil nous intéresse. Êtes-vous disponible pour un entretien jeudi ?']);
        Message::create(['expediteur_id' => $etudiant->id, 'destinataire_id' => $entreprises[0]->id,
            'contenu' => 'Bonjour, merci beaucoup ! Oui, jeudi me convient parfaitement.']);

        $etudiant->notify(new Alerte('Entretien demandé', ':nom souhaite vous rencontrer.',
            route('etudiant.candidatures'), 'calendar-event', 'warning', ['nom' => 'Chinguetti Digital']));
        $etudiant->notify(new Alerte('Candidature acceptée 🎉', 'Félicitations, une entreprise a accepté votre candidature.',
            route('etudiant.candidatures'), 'check-circle', 'success'));

        // Comptes de démonstration actifs d'office (les entreprises n'attendent pas la validation de l'admin).
        Utilisateur::where(fn ($q) => $q->where('email', 'like', '%@demo.test')->orWhere('email', 'like', '%@demo-entreprise.test'))
            ->update(['valide_at' => now()]);
    }
}
