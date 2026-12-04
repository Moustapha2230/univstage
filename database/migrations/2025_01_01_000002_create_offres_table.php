<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
{
    Schema::create('offres', function (Blueprint $table) {
        $table->id();
        $table->string('titre');
        $table->text('description');
        $table->string('lieu'); // ← À AJOUTER
        $table->date('date_debut'); // ← À AJOUTER
        $table->date('date_fin');   // ← À AJOUTER
        $table->unsignedBigInteger('entreprise_id'); // ← À AJOUTER
        $table->timestamps();

        $table->foreign('entreprise_id')->references('id')->on('utilisateurs')->onDelete('cascade');
    });
}



    public function down()
    {
        Schema::dropIfExists('offres');
    }
};

