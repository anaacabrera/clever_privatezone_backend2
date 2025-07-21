<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aplicacion extends Model
{
    protected $table = 'aplicaciones';
    use HasFactory;

    public function usuarios()
    {
        return $this->belongsToMany(Usuario::class, 'usuarios_aplicaciones', 'aplicacion_id', 'usuario_id');
    }

    public function sugerencias()
    {
        return $this->hasMany(Sugerencia::class);
    }

    public function activaciones()
    {
        return $this->hasMany(Activacion::class);
    }

    public function novedades()
    {
        return $this->hasMany(Novedad::class);
    }

    public function grupos()
    {
        return $this->hasMany(Novedad::class);
    }

    public function bdcs()
    {
        return $this->hasMany(Bdc::class);
    }

    public function videos()
    {
        return $this->belongsToMany(Video::class);
    }


}
