<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsuarioDocumentoDescarga extends Model
{
    use HasFactory;

    protected $table = 'usuario_documento_descarga';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'documento_id',
        'downloaded_at',
    ];

    public static function withRelations()
    {
        return [
            'usuario',
            'documento',
        ];
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function documento()
    {
        return $this->belongsTo(Documento::class, 'documento_id');
    }
}
