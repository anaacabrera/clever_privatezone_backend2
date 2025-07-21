<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Documento extends Model
{
    protected $table = 'documentos';
    public $timestamps = false;
    use HasFactory;

     protected $fillable = [
        'titulo',
        'descripcion',
        'archivo',
        'size',
        'fecha_documento'
    
    ];


    public function grupos()
    {
        return $this->belongsToMany(Grupo::class, 'grupos_documentos', 'documento_id', 'grupo_id');
    }

    public static function withRelations()
    {
         return ['grupos','grupos.aplicacion' ];
    }

     protected static function boot()
    {
        parent::boot();

        static::creating(function ($documento) {
            $documento->createdAtDate = Carbon::now()->toDateString(); 
            $documento->createdAtTime = Carbon::now()->toDateTimeString();
        });
    }

}
