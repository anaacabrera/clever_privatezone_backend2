<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $table = 'grupos';
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'aplicacion_id'
    ];

    public static function withRelations()
    {
        return [
            'aplicacion:id,nombre'
        ];
    }

    public function usuarios()
    {
        return $this->belongsToMany(Usuario::class);
    }

    public function documentos()
    {
        return $this->belongsToMany(Documento::class, 'grupos_documentos', 'grupo_id', 'documento_id');
    }

    public function aplicacion()
    {
        return $this->belongsTo(Aplicacion::class, 'aplicacion_id');
    }
}
