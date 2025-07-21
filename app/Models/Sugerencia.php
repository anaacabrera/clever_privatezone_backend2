<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Sugerencia extends Model
{
    protected $table = 'sugerencias';
    use HasFactory;
    public $timestamps = false;

    public static function withRelations()
    {
        return [
            'usuario:id,nombre,apellido',
            'aplicacion:id,nombre'
        ];
    }

    protected $fillable = [
        'descripcion',
        'usuario_id',
        'comentario',
        'isSolved',
    ];

    protected static $fieldMap = [
        'aplicacion' => 'aplicacion_id',
        'comentario' => 'comentario',
        'sugerencia' => 'descripcion',
        'isSolved' => 'isSolved',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function aplicacion()
    {
        return $this->belongsTo(Aplicacion::class, 'aplicacion_id');
    }

    public function votantes()
    {
        return $this->belongsToMany(Usuario::class, 'votos', 'sugerencia_id', 'usuario_id');
    }

    public static function mapFields($data)
    {
        $mappedData = [];

        foreach (static::$fieldMap as $requestField => $dbField) {
            if (isset($data[$requestField])) {
                $mappedData[$dbField] = $data[$requestField];
            }
        }

        return $mappedData;
    }


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($sugerencia) {
            $sugerencia->createdAtDate = Carbon::now()->toDateString();
            $sugerencia->createdAtTime = Carbon::now()->toDateTimeString();
            $sugerencia->isSolved = 0;
            $sugerencia->aplicacion_id = 2;
        });

    }
}
