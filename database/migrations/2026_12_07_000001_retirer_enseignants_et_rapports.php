<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * UnivStage ne garde que les étudiants, les entreprises et l'administrateur.
 * Suppression des enseignants, des rapports de stage et des champs liés à l'université.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('rapports');

        // Les messages et notifications de ces comptes partent avec eux (clés en cascade).
        $ids = DB::table('utilisateurs')->where('role', 'enseignant')->pluck('id');
        DB::table('notifications')->where('notifiable_type', 'App\\Models\\Utilisateur')->whereIn('notifiable_id', $ids)->delete();
        DB::table('utilisateurs')->whereIn('id', $ids)->delete();

        foreach (['etablissement', 'insertion_professionnelle'] as $colonne) {
            if (Schema::hasColumn('utilisateurs', $colonne)) {
                Schema::table('utilisateurs', fn (Blueprint $table) => $table->dropColumn($colonne));
            }
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE utilisateurs MODIFY role ENUM('etudiant', 'entreprise', 'admin') NOT NULL");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE utilisateurs MODIFY role ENUM('etudiant', 'entreprise', 'enseignant', 'admin') NOT NULL");
        }

        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->string('etablissement')->nullable();
            $table->boolean('insertion_professionnelle')->default(false);
        });

        Schema::create('rapports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('utilisateurs')->cascadeOnDelete();
            $table->unsignedBigInteger('enseignant_id')->nullable();
            $table->string('enseignant_email')->nullable();
            $table->string('fichier');
            $table->unsignedTinyInteger('note')->nullable();
            $table->text('commentaire')->nullable();
            $table->timestamps();
        });
    }
};
