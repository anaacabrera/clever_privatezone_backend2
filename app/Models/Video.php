<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'videos';

    protected $fillable = [
        'createdAtDate',
        'createdAtTime',
        'titulo',
        'archivo',
        'categoria_id',
        'codigo'
    ];

    public static function withRelations()
    {
        return [
            'categoria:id,nombre,padre_id,codigo',
            'aplicaciones:id'
        ];
    }

    public function aplicaciones()
    {
        return $this->belongsToMany(Aplicacion::class, 'aplicaciones_videos', 'video_id', 'aplicacion_id');
    }



    // Relación: Un video pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function espectadores()
{
    return $this->belongsToMany(Usuario::class, 'usuario_video_visto', 'video_id', 'usuario_id')
                ->withTimestamps();
}

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($video) {
            $video->createdAtDate = Carbon::now()->toDateString();
            $video->createdAtTime = Carbon::now()->toDateTimeString();
        });
    }
}
