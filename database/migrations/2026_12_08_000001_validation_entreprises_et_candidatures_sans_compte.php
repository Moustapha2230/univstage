<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 1. Les comptes entreprise doivent être validés par l'administrateur (valide_at).
 * 2. Un visiteur peut postuler sans compte : etudiant_id devient facultatif et la
 *    candidature garde alors les coordonnées du candidat.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->timestamp('valide_at')->nullable()->after('role');
        });
        // Les comptes déjà existants restent actifs.
        DB::table('utilisateurs')->update(['valide_at' => now()]);

        Schema::table('candidatures', function (Blueprint $table) {
            $table->string('candidat_prenom')->nullable()->after('etudiant_id');
            $table->string('candidat_nom')->nullable()->after('candidat_prenom');
            $table->string('candidat_email')->nullable()->after('candidat_nom');
            $table->string('candidat_telephone', 20)->nullable()->after('candidat_email');
        });
        $this->etudiantFacultatif(true);
    }

    /** Laravel 10 sans doctrine/dbal ne sait pas modifier une colonne : SQL direct (MySQL / MariaDB). */
    private function etudiantFacultatif(bool $facultatif): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE candidatures MODIFY etudiant_id BIGINT UNSIGNED ' . ($facultatif ? 'NULL' : 'NOT NULL'));
        }
    }

    public function down(): void
    {
        DB::table('candidatures')->whereNull('etudiant_id')->delete();
        $this->etudiantFacultatif(false);
        Schema::table('candidatures', function (Blueprint $table) {
            $table->dropColumn(['candidat_prenom', 'candidat_nom', 'candidat_email', 'candidat_telephone']);
        });
        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->dropColumn('valide_at');
        });
    }
};
