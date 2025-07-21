<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Factura extends Model
{
    protected $table = 'facturas';
    use HasFactory;

    public $timestamps = false;

    public static bool $userRelated = true;

    protected $fillable = [
        'num',
        'fecha_emision',
        'usuario_id',
        'archivo',
    ];

    public static function withRelations()
    {
        return [
            'usuario:id,nombre',
        ];
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($soporte) {
            $soporte->createdAtDate = Carbon::now()->toDateString();
            $soporte->createdAtTime = Carbon::now()->toDateTimeString();
        });
    }
}
