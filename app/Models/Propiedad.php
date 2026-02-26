<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Propiedad extends Model 
{
    
    protected $table = 'propiedades';

    
    protected $fillable = [
        'zona_id', 
        'direccion', 
        'precio_alquiler', 
        'habitaciones'
    ];

    
    public function zona() 
    {
        return $this->belongsTo(Zona::class);
    }
}