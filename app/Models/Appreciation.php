<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appreciation extends Model
{
    protected $table = 'appreciation';
    protected $fillable = [
        'training_request_id',
        'raison_sociale_de_lentreprise',
        'nom_du_responsable_du_stage',
        'fonction',
        'nom_du_stagiaire',
        'etablissement',
        'spécialité',
        'période_du_stage_au',
        'période_du_stage_de',
        'ponctualite_assiduite',
        'ponctualite_assiduite_observation',
        'initiative',
        'initiative_observation',
        'connaissances_professionnaelles',
        'connaissances_professionnaelles_observation',
        'connaissances_des_equipe_utilisees',
        'connaissances_des_equipe_utilisees_observation',
        'qualite_des_travaux_realises',
        'qualite_des_travaux_realises_observation',
        'rapidite',
        'rapidite_observation',
        'ordre_methode_proprete',
        'ordre_methode_proprete_observation',
        'capacite_dadaptation',
        'capacite_dadaptation_observation',
        'appreciation_globale_sur_le_stagaire',
    ];

    public function trainingRequest()
    {
        return $this->belongsTo(TrainingRequest::class);
    }
}