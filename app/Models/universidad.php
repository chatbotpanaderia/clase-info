<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Carrera;

class Universidad extends Model
{
    protected $fillable = [
        'nombre',
        'imagen',
        'descripcion',
        'web',
        'telefono',
        'contacto',
        'youtube',
        'facebook',
        'instagram',
    ];

    public function carreras()
    {
        return $this->belongsToMany(
            Carrera::class,
            'universidad_carreras',
            'universidad_id',
            'carrera_id'
        );
    }
}
