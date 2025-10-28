<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsuarioVideoVisto extends Model
{
    use HasFactory;

    protected $table = 'usuario_video_visto';

    protected $fillable = [
        'usuario_id',
        'video_id',
    ];

    public static function eliminarPorVideo($videoId)
    {
        return self::where('video_id', $videoId)->delete();
    }
}
