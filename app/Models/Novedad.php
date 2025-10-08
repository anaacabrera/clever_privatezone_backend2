<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Novedad extends Model
{
    protected $table = 'novedades';
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'titulo', 'descripcion', 'fecha_novedad', 'aplicacion_id', 'destacada', 'notificar', 'createdAtDate', 'createdAtTime'
    ];

    public static function withRelations()
    {
        return [
            'aplicacion:id,nombre'
        ];
    }

    public function aplicacion()
    {
        return $this->belongsTo(Aplicacion::class, 'aplicacion_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($novedad) {
            $novedad->createdAtDate = Carbon::now()->toDateString(); 
            $novedad->createdAtTime = Carbon::now()->toDateTimeString();
            if (is_null($novedad->destacada)) {
                $novedad->destacada = 0;
            }
            if (is_null($novedad->notificar)) {
                $novedad->notificar = 0;
            }
        });
    }
}
