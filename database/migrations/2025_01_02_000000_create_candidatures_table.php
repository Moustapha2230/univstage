<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCandidaturesTable extends Migration
{
    public function up()
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('etudiant_id');
            $table->unsignedBigInteger('offre_id');
            $table->text('lettre_motivation');
            $table->string('statut')->default('en attente');
            $table->timestamps();

            // Clés étrangères
            $table->foreign('etudiant_id')->references('id')->on('utilisateurs')->onDelete('cascade');
            $table->foreign('offre_id')->references('id')->on('offres')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('candidatures');
    }
}

