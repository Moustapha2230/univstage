<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Le rôle « admin » est utilisé par l'application mais n'était pas dans l'énumération.
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE utilisateurs MODIFY role ENUM('etudiant','enseignant','entreprise','admin') NOT NULL");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE utilisateurs MODIFY role ENUM('etudiant','enseignant','entreprise') NOT NULL");
        }
    }
};
