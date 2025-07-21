<?php

namespace App\Observers;

use App\Models\Sugerencia;
use App\Models\Notificacion;
use Illuminate\Support\Facades\Mail;
use App\Mail\NuevaSugerenciaEmail;

class SugerenciaObserver
{
    public function created(Sugerencia $sugerencia)
    {
        $usuario = $sugerencia->usuario;
        $rol = $usuario ? $usuario->rol : null;
        if (
            $usuario &&
            $usuario->rol &&
            $rol->nombre === 'User'
        ) {
            $usuarios = \App\Models\Usuario::whereHas('rol', function ($q) {
                $q->where('nombre', 'Admin');
            })->get();

            foreach ($usuarios as $usuario) {
                \App\Models\Notificacion::create([
                    'usuario_id'    => $usuario->id,
                    'tipo'          => 'sugerencia',
                    'referencia_id' => $sugerencia->id,
                    'mensaje'       => 'Se ha añadido una nueva sugerencia nº' . $sugerencia->id,
                    'url'           => '/sugerencias',
                    'leida'         => false,
                    'aplicacion_id' => $sugerencia->aplicacion_id
                ]);
            }
        }

         $usuario = \App\Models\Usuario::with('rol')->find($sugerencia->usuario_id);

        Mail::to('soporte@cleverbsolutions.com')->send(new NuevaSugerenciaEmail($sugerencia, $usuario));
    }

    public function updated(Sugerencia $sugerencia)
    {
        if ($sugerencia->isDirty('comentario')) {
            $usuario = auth()->user();
            $rol = $usuario ? $usuario->rol : null;
            if (
                $usuario &&
                $rol &&
                $rol->nombre === 'Admin' &&
                $sugerencia &&
                $usuario->id != $sugerencia->usuario_id
            ) {
                \App\Models\Notificacion::create([
                    'usuario_id'    => $sugerencia->usuario_id,
                    'tipo'          => 'sugerencia',
                    'referencia_id' => $sugerencia->id,
                    'mensaje'       => 'El equipo técnico a respondido a su sugerencia nº' . $sugerencia->id,
                    'url'           => '/sugerencias' ,
                    'leida'         => false,
                    'aplicacion_id' => $sugerencia->aplicacion_id
                ]);

                $usuarioSugerencia = \App\Models\Usuario::find($sugerencia->usuario_id);

                 Mail::to($usuarioSugerencia->email)->send(new NuevaSugerenciaEmail($sugerencia, $usuario));
            }
        }
    }

    public function deleting(Sugerencia $sugerencia) {
        Notificacion::where('referencia_id', $sugerencia->id)
            ->delete();
    }
}
