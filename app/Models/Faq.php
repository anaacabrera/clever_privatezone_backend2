<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Faq extends Model
{
    use HasFactory;

    protected $table = 'faq';
    public $timestamps = false;

    protected $fillable = [
        'asunto',
        'pregunta',
        'solucion',
        'aplicacion_id',
    ];

    public function aplicacion()
    {
        return $this->belongsTo(Aplicacion::class, 'aplicacion_id');
    }

    // Opcional: setea fechas automáticamente al crear
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($seguimiento) {
            $seguimiento->createdAtDate = Carbon::now()->toDateString();
            $seguimiento->createdAtTime = Carbon::now()->toTimeString();
        });
    }
}