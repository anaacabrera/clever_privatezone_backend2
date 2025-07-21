<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Activacion extends Model
{
    protected $table = 'activaciones';
    use HasFactory;

    protected $fillable = [
        'estado',
        'idInstalacion',
        'descripcion',
        'usuario_id',
        'aplicacion_id', 
        'activacionKey'
    ];

    public $timestamps = false;

    public function aplicacion()
    {
        return $this->belongsTo(Aplicacion::class, 'aplicacion_id');
    }


    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($activacion) {
            $activacion->createdAtDate = Carbon::now()->toDateString();
            $activacion->createdAtTime = Carbon::now()->toDateTimeString();
            // $activacion->estado = 1;
        });
    }
}
