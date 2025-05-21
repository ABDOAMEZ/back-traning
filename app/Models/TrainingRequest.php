<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingRequest extends Model
{
    protected $fillable = [
        'trainee_id', 'institute_id', 'cv_file', 'application_letter_file', 'national_id', 'national_id_image_front','national_id_image_back', 'status',
        'start_date', 'end_date', 'specialty', 'company_name', 'company_activity', 'company_address', 'company_phone', 'responsble', 'commune_id'
    ];

    public function trainee()
    {
        return $this->belongsTo(User::class, 'trainee_id');
    }

    public function institute()
    {
        return $this->belongsTo(User::class, 'institute_id');
    }

    

    public function documents()
{
    return $this->hasMany(Document::class, 'training_request_id');
}
}