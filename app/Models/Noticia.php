<?php

namespace App\Models;
use App\Models\Notificacion;

use Carbon\Carbon;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Noticia extends Model
{
    protected $table = 'noticias';
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'contenido',
        'vistas',
        'notificar'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($noticia) {
            $noticia->createdAtDate = Carbon::now()->toDateString();
            $noticia->createdAtTime = Carbon::now()->toDateTimeString();
            
            // Solo asignar 200 a vistas si no se ha proporcionado un valor
            if (!isset($noticia->vistas)) {
                $noticia->vistas = 200;
            }
            if (is_null($noticia->notificar)) {
                $noticia->notificar = 0;
            }
        });
    }
}
