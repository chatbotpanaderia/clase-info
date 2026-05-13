<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Universidad;

class Carrera extends Model
{
    protected $fillable = [
        'nombre',
        'imagen',
        'descripcion',
        'universidad_id',
    ];

    // Relación: una carrera pertenece a una universidad
    public function universidad()
    {
        return $this->belongsTo(
            Universidad::class,
            'universidad_id'
        );
    }
}
