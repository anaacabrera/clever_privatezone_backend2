<?php

namespace App\Observers;

use App\Models\Sugerencia;
use App\Models\Notificacion;
use Illuminate\Support\Facades\Mail;
use App\Mail\NuevaSugerenciaEmail;
use Illuminate\Support\Facades\Log;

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

        Mail::to(env('SOPORTE_EMAIL'))->send(new NuevaSugerenciaEmail($sugerencia, $usuario));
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
                    'url'           => '/sugerencias',
                    'leida'         => false,
                    'aplicacion_id' => $sugerencia->aplicacion_id
                ]);

                $usuarioSugerencia = \App\Models\Usuario::find($sugerencia->usuario_id);

                // Enviar email solo si es válido
                try {
                    if (filter_var($usuario->email, FILTER_VALIDATE_EMAIL)) {
                        Mail::to($usuarioSugerencia->email)->send(new NuevaSugerenciaEmail($sugerencia, $usuario));
                    } else {
                        Log::warning("Email no válido omitido: {$usuarioSugerencia->email}");
                    }
                } catch (\Exception $e) {
                    // Registrar error pero continuar con el proceso
                    Log::error("Error al enviar email a {$usuarioSugerencia->email}: {$e->getMessage()}");
                }
            }
        }
    }

    public function deleting(Sugerencia $sugerencia)
    {
        Notificacion::where('referencia_id', $sugerencia->id)
            ->delete();
    }
}
