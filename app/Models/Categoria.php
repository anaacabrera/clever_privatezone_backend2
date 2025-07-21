<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
        'padre_id',
        'codigo' // Asegúrate de incluir este campo si existe en la tabla
    ];

    public static function withRelations()
    {
        return [
            'subcategorias',
            'videos',

        ];
    }

    // Relación: Una categoría tiene muchos videos
    public function videos()
    {
        return $this->hasMany(Video::class, 'categoria_id');
    }

    // Relación: Una categoría puede tener muchas subcategorías (hijos)
    public function subcategorias()
    {
        return $this->hasMany(Categoria::class, 'padre_id');
    }

    // Relación: Una categoría puede tener un padre
    public function padre()
    {
        return $this->belongsTo(Categoria::class, 'padre_id');
    }
}
