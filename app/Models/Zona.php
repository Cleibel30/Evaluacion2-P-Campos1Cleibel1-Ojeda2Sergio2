<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zona extends Model
{

    protected $fillable = ['nombre'];

    public function propiedades()
    {
        return $this->hasMany(Propiedad::class);
    }
}