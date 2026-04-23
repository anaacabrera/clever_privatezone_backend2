<?php

namespace App\Observers;

use App\Models\Novedad;
use App\Models\Notificacion;

class NovedadObserver
{
    public function created(Novedad $novedad)
    {
        if ($novedad->notificar) { // Check if notification is enabled
            $usuarios = $this->obtenerUsuariosNotificables($novedad);

            foreach ($usuarios as $usuario) {
                \App\Models\Notificacion::create([
                    'usuario_id'    => $usuario->id,
                    'tipo'          => 'novedad',
                    'referencia_id' => $novedad->id,
                    'mensaje'       => 'Novedad añadida: ' . $novedad->titulo,
                    'url'           => '/novedades',
                    'leida'         => false,
                    'aplicacion_id' => $novedad->aplicacion_id
                ]);
            }
        }
    }

    public function updated(Novedad $novedad)
    {
        // Solo si el campo 'notificar' ha cambiado
        if ($novedad->isDirty('notificar')) {
            if ($novedad->notificar) {
                // Si ahora es true, crear notificaciones para usuarios de la misma aplicacion que no sean admin
                $usuarios = $this->obtenerUsuariosNotificables($novedad);

                foreach ($usuarios as $usuario) {
                    \App\Models\Notificacion::firstOrCreate([
                        'usuario_id'    => $usuario->id,
                        'tipo'          => 'novedad',
                        'referencia_id' => $novedad->id,
                    ], [
                        'mensaje'       => 'Novedad añadida: ' . $novedad->titulo,
                        'url'           => '/novedades',
                        'leida'         => false,
                        'aplicacion_id' => $novedad->aplicacion_id
                    ]);
                }
            } else {
                Notificacion::where('tipo', 'novedad')
                    ->where('referencia_id', $novedad->id)
                    ->delete();
            }
        }
    }

    public function deleting(Novedad $novedad)
    {
        Notificacion::where('tipo', 'novedad')
                    ->where('referencia_id', $novedad->id)
                    ->delete();
    }

    private function obtenerUsuariosNotificables(Novedad $novedad)
    {
        return \App\Models\Usuario::whereHas('aplicaciones', function ($q) use ($novedad) {
            $q->where('aplicaciones.id', $novedad->aplicacion_id);
        })->whereHas('rol', function ($q) {
            $q->where('nombre', '!=', 'Admin');
        })->get();
    }
}
