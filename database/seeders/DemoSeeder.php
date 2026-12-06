<?php

namespace Database\Seeders;

use App\Models\Candidature;
use App\Models\Message;
use App\Models\Offre;
use App\Models\Rapport;
use App\Models\Utilisateur;
use App\Notifications\Alerte;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Données de démonstration (entreprises et noms fictifs).
 * Lancer avec : php artisan db:seed --class=DemoSeeder
 * Tous les comptes ont le mot de passe « password ».
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $mdp = Hash::make('password');

        $entreprises = collect([
            ['NovaTech Solutions', 'Informatique', 'Sfax'],
            ['Atlas Data Lab', 'IA & Data Science', 'Tunis'],
            ['Médina Marketing', 'Marketing', 'Sousse'],
            ['BatiSud Ingénierie', 'Génie Civil', 'Sfax'],
            ['Kairos Finance', 'Finance', 'Tunis'],
            ['Pixel & Co Studio', 'Design', 'Monastir'],
            ['TransLog Express', 'Logistique', 'Gabès'],
            ['ElecPro Systems', 'Électronique', 'Bizerte'],
        ])->map(fn ($e, $i) => Utilisateur::create([
            'nom' => $e[0],
            'prenom' => 'Service RH',
            'email' => 'rh' . ($i + 1) . '@demo-entreprise.test',
            'password' => $mdp,
            'role' => 'entreprise',
            'domaine_travail' => $e[1],
            'adresse' => $e[2],
        ]));

        $enseignant = Utilisateur::create([
            'nom' => 'Ben Salah', 'prenom' => 'Karim', 'email' => 'enseignant@demo.test',
            'password' => $mdp, 'role' => 'enseignant', 'specialite' => 'Génie logiciel',
        ]);

        $etudiants = collect([
            ['Trabelsi', 'Amine', 'Informatique'],
            ['Haddad', 'Sarra', 'IA & Data Science'],
            ['Mansour', 'Youssef', 'Finance'],
            ['Chaabane', 'Ines', 'Marketing'],
            ['Gharbi', 'Omar', 'Génie Civil'],
        ])->map(fn ($e, $i) => Utilisateur::create([
            'nom' => $e[0], 'prenom' => $e[1],
            'email' => $i === 0 ? 'etudiant@demo.test' : 'etudiant' . ($i + 1) . '@demo.test',
            'password' => $mdp, 'role' => 'etudiant',
            'niveau_etude' => ['Licence 3', 'Master 1', 'Cycle ingénieur 2'][$i % 3],
            'specialite' => $e[2], 'etablissement' => 'Université de Sfax',
        ]));

        $catalogue = [
            'Informatique' => ['Développeur Full Stack Laravel / Vue', 'Stage DevOps & Cloud', 'Développeur mobile Flutter'],
            'IA & Data Science' => ['Data Analyst junior', 'Stage PFE : vision par ordinateur', 'Ingénieur Machine Learning'],
            'Marketing' => ['Chargé de marketing digital', 'Community manager', 'Assistant growth marketing'],
            'Génie Civil' => ['Assistant conducteur de travaux', 'Stage bureau d\'études béton armé'],
            'Finance' => ['Analyste financier', 'Stage audit et contrôle de gestion'],
            'Design' => ['UI/UX Designer', 'Graphiste motion design'],
            'Logistique' => ['Assistant supply chain', 'Stage optimisation des tournées'],
            'Électronique' => ['Ingénieur systèmes embarqués', 'Stage IoT et capteurs'],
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

        // Quelques candidatures, favoris, messages et rapports pour l'étudiant de démo.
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
            'contenu' => 'Bonjour Amine, votre profil nous intéresse. Êtes-vous disponible pour un entretien jeudi ?']);
        Message::create(['expediteur_id' => $etudiant->id, 'destinataire_id' => $entreprises[0]->id,
            'contenu' => 'Bonjour, merci beaucoup ! Oui, jeudi me convient parfaitement.']);

        Rapport::create(['etudiant_id' => $etudiant->id, 'enseignant_id' => $enseignant->id,
            'enseignant_email' => $enseignant->email, 'fichier' => 'rapports/demo.pdf',
            'note' => 16, 'commentaire' => 'Très bon travail, analyse claire.']);
        Rapport::create(['etudiant_id' => $etudiants[1]->id, 'enseignant_id' => $enseignant->id,
            'enseignant_email' => $enseignant->email, 'fichier' => 'rapports/demo.pdf']);

        $etudiant->notify(new Alerte('Entretien demandé', 'NovaTech Solutions souhaite vous rencontrer.',
            route('etudiant.candidatures'), 'calendar-event', 'warning'));
        $etudiant->notify(new Alerte('Rapport noté', 'Votre rapport a reçu la note de 16/20.',
            route('etudiant.rapports'), 'award', 'success'));
    }
}
