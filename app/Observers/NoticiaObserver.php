<?php

namespace App\Observers;

use App\Models\Noticia;
use App\Models\Notificacion;
use Illuminate\Support\Facades\Mail;
use App\Mail\NuevaNoticiaEmail;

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

            Mail::to($usuario->email)->send(new NuevaNoticiaEmail($noticia, $usuario));
        }
    }

    public function deleting(Noticia $novedad) {
        Notificacion::where('referencia_id', $novedad->id)
            ->delete();
    }
}
