<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Soporte extends Model
{
    protected $table = 'soportes';
    use HasFactory;

    public $timestamps = false;

    public static bool $userRelated = true;

    protected $fillable = [
        'asunto',
        'descripcion',
        'usuario_id',
        'valoracion_id',
        'estado',
        'aplicacion_id',
        'archivo',
        'email'
    ];

    protected static $fieldMap = [
        'usuario' => 'usuario_id',
        'asunto' => 'asunto',
        'descripcion' => 'descripcion',
        'archivo' => 'archivo',
        'aplicacion' => 'aplicacion_id',
        'aplicacion_id' => 'aplicacion_id',
        'email' => 'email'

    ];

    public static function withRelations()
    {
        return [
            'usuario:id,nombre,apellido,email',
            'aplicacion:id,nombre',
            'seguimientos.usuario.rol'
        ];
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function valoracion()
    {
        return $this->belongsTo(Valoracion::class, 'valoracion_id');
    }

    public function aplicacion()
    {
        return $this->belongsTo(Aplicacion::class, 'aplicacion_id');
    }
    public function seguimientos()
    {
        return $this->hasMany(Seguimiento::class, 'soporte_id')->with('usuario');
    }

    /**
     * Mapea los campos de entrada del cliente al formato de la base de datos.
     *
     * @param  array  $data
     * @return array
     */
    public static function mapFields($data)
    {
        $mappedData = [];

        foreach (static::$fieldMap as $requestField => $dbField) {
            if (isset($data[$requestField])) {
                $mappedData[$dbField] = $data[$requestField];
            }
        }

        return $mappedData;
    }


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($soporte) {
            $soporte->createdAtDate = Carbon::now()->toDateString();
            $soporte->createdAtTime = Carbon::now()->toDateTimeString();
            $soporte->valoracion_id = 2;
            $soporte->estado = 1;
        });
    }
}
