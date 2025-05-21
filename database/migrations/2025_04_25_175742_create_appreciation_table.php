<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('appreciation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_request_id')->constrained('training_requests')->onDelete('cascade');
            $table->string('raison_sociale_de_lentreprise');
            $table->string('nom_du_responsable_du_stage');
            $table->string('fonction');
            $table->string('nom_du_stagiaire');
            $table->string('etablissement');
            $table->string('spécialité');
            $table->date('période_du_stage_au');
            $table->date('période_du_stage_de');
            $table->string('ponctualite_assiduite');
            $table->string('ponctualite_assiduite_observation')->nullable();
            $table->string('initiative');
            $table->string('initiative_observation')->nullable();
            $table->string('connaissances_professionnaelles');
            $table->string('connaissances_professionnaelles_observation')->nullable();
            $table->string('connaissances_des_equipe_utilisees');
            $table->string('connaissances_des_equipe_utilisees_observation')->nullable();
            $table->string('qualite_des_travaux_realises');
            $table->string('qualite_des_travaux_realises_observation')->nullable();
            $table->string('rapidite');
            $table->string('rapidite_observation')->nullable();
            $table->string('ordre_methode_proprete');
            $table->string('ordre_methode_proprete_observation')->nullable();
            $table->string('capacite_dadaptation');
            $table->string('capacite_dadaptation_observation')->nullable();
            $table->string('appreciation_globale_sur_le_stagaire');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('appreciations');
    }
};