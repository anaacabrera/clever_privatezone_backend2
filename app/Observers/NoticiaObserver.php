<?php

namespace App\Observers;

use App\Models\Noticia;
use App\Models\Notificacion;
use Illuminate\Support\Facades\Mail;
use App\Mail\NuevaNoticiaEmail;
use Illuminate\Support\Facades\Log;

class NoticiaObserver
{
    public function created(Noticia $noticia)
    {
        $usuarios = \App\Models\Usuario::whereHas('rol', function ($q) {
            $q->where('nombre', 'User');
        })->get();

        foreach ($usuarios as $usuario) {
            \App\Models\Notificacion::create([
                'usuario_id'    => $usuario->id,
                'tipo'          => 'noticia',
                'referencia_id' => $noticia->id,
                'mensaje'       => 'Se ha añadido una nueva noticia',
                'url'           => '/noticias',
                'leida'         => false,
                'aplicacion_id' => $noticia->aplicacion_id
            ]);

            // Enviar email solo si notificar es true y el email es válido
            if ($noticia->notificar) {
                try {
                    if (filter_var($usuario->email, FILTER_VALIDATE_EMAIL)) {
                        Mail::to($usuario->email)->send(new NuevaNoticiaEmail($noticia, $usuario));
                    } else {
                        Log::warning("Email no válido omitido: {$usuario->email}");
                    }
                } catch (\Exception $e) {
                    // Registrar error pero continuar con el proceso
                    Log::error("Error al enviar email a {$usuario->email}: {$e->getMessage()}");
                }
            }
        }
    }

    public function updated(Noticia $noticia)
    {
        // Solo si el campo 'notificar' ha cambiado
        if ($noticia->isDirty('notificar')) {
            if ($noticia->notificar) {
                // Solo enviar emails, NO crear notificaciones de nuevo
                $usuarios = \App\Models\Usuario::whereHas('rol', function ($q) {
                    $q->where('nombre', 'User');
                })->get();

                foreach ($usuarios as $usuario) {
                    try {
                        if (filter_var($usuario->email, FILTER_VALIDATE_EMAIL)) {
                            Mail::to($usuario->email)->send(new NuevaNoticiaEmail($noticia, $usuario));
                        } else {
                            Log::warning("Email no válido omitido: {$usuario->email}");
                        }
                    } catch (\Exception $e) {
                        Log::error("Error al enviar email a {$usuario->email}: {$e->getMessage()}");
                    }
                }
            } else {
                // Si ahora es false, eliminar notificaciones
                Notificacion::where('tipo', 'noticia')
                    ->where('referencia_id', $noticia->id)
                    ->delete();
            }
        }
    }

    public function deleting(Noticia $novedad) {
        Notificacion::where('referencia_id', $novedad->id)
            ->delete();
    }
}
