<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Academico extends Model
{
    protected $fillable = [
        'materia',
        'plan_estudios',
        'semestre',
    ];
}
