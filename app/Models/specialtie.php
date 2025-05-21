<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class specialtie extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'parent_id',
        'institute_id'
    ];
}
