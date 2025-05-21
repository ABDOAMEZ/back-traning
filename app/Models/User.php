<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    protected $fillable = [
        'name', 'email', 'password', 'role', 'ville'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function trainingRequests()
    {
        return $this->hasMany(TrainingRequest::class, 'trainee_id');
    }
}