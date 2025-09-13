<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Seguimiento extends Model
{
    use HasFactory;

    protected $table = 'seguimientos';
    public $timestamps = false;

    protected $fillable = [
        'createdAtDate',
        'createdAtTime',
        'comentario',
        'archivo',
        'soporte_id',
        'usuario_id'
    ];

    public static function withRelations()
    {
        return ['usuario.rol'];
    }

    // Relación: Un seguimiento pertenece a un soporte
    public function soporte()
    {
        return $this->belongsTo(Soporte::class, 'soporte_id');
    }

    // Relación: Un seguimiento pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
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
