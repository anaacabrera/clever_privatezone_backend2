<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = 'usuarios';

    public $timestamps = false;

    public function getAuthPassword()
    {
        return $this->passwd;
    }

    public static function withRelations()
    {
        return ['aplicaciones', 'grupos', 'rol'];
    }

    protected $fillable = [
        'userName',
        'passwd',
        'nombre',
        'apellido',
        'activo',
        'email',
        'rol_id',
        'telefono',
        'localidad',
        'provincia',
        'CIF',
        'CP',
        'direccion',
        'paisCompany',
        'cta_contable',
        'clave_admin',
    ];

    public function aplicaciones()
    {
        return $this->belongsToMany(Aplicacion::class, 'usuarios_aplicaciones', 'usuario_id', 'aplicacion_id')
            ->withPivot('numPuestos', 'pred');
    }

    // Relación uno a muchos: un usuario pertenece a un solo rol
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    public function facturas()
    {
        return $this->hasMany(Factura::class, 'usuario_id');
    }

    public function grupos()
    {
        return $this->belongsToMany(Grupo::class, 'usuarios_grupos', 'usuario_id', 'grupo_id');
    }

    public function sugerencias()
    {
        return $this->hasMany(Sugerencia::class);
    }

    public function soportes()
    {
        return $this->hasMany(Soporte::class);
    }

    public function isAdmin()
    {
        return $this->rol && $this->rol->nombre === 'Admin';
    }

    public function votosSugerencias()
    {
        return $this->belongsToMany(Sugerencia::class, 'votos', 'usuario_id', 'sugerencia_id');
    }

    public function videosVistos()
{
    return $this->belongsToMany(Video::class, 'usuario_video_visto', 'usuario_id', 'video_id')
                ->withTimestamps();
}

    protected static $fieldMap = [
        'username' => 'userName',
        'password' => 'password',
        'nombre' => 'nombre',
        'email' => 'email',
        'apellido' => 'apellido',
        'estado' => 'activo',
        'rol_id' => 'rol_id',
    ];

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

        static::creating(function ($usuario) {
            // Asignar la fecha actual cuando se crea el usuario
            $usuario->createdAtDate = Carbon::now()->toDateString();
            $usuario->createdAtTime = Carbon::now()->toDateTimeString();
            $usuario->clave_admin = 'Admin1234';

            // // Encriptar la contraseña antes de guardarla
            // if ($usuario->password) {
            //     $usuario->password = Hash::make($usuario->password);
            // }
        });
    }
}
