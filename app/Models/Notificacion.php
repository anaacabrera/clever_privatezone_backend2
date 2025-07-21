<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Notificacion extends Model
{
    protected $table = 'notificaciones';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'tipo',
        'referencia_id',
        'mensaje',
        'url',
        'leida',
        'aplicacion_id',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($notificacion) {
            $notificacion->created_at = Carbon::now();
        });
    }
}