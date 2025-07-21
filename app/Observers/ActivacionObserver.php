<?php

namespace App\Observers;

use App\Models\Activacion;
use App\Models\Email;
use App\Models\Notificacion;
use Illuminate\Support\Facades\Mail;
use App\Mail\NuevaActivacionEmail;

class ActivacionObserver
{
    public function created(Activacion $activacion)
    {
        if ($activacion->estado != 0) {
            return;
        }

        $usuarios = \App\Models\Usuario::whereHas('rol', function ($q) {
            $q->where('nombre', 'admin');
        })->get();

        foreach ($usuarios as $usuario) {
            \App\Models\Notificacion::create([
                'usuario_id'    => $usuario->id,
                'tipo'          => 'activacion',
                'referencia_id' => $activacion->id,
                'mensaje'       => 'Se ha añadido una nueva activación que excede el número de puestos' . ' Id: ' . $activacion->id,
                'url'           => '/activaciones/',
                'leida'         => false,
                'aplicacion_id' => $activacion->aplicacion_id
            ]);
        }

        // Enviar email
        $usuario = \App\Models\Usuario::with('rol')->find($activacion->usuario_id);

        Mail::to('soporte@cleverbsolutions.com')->send(new NuevaActivacionEmail($activacion, $usuario, 'emails.nueva_activacion_admin', 'Activación excede el número de puestos'));
    }

    public function deleting(Activacion $activacion)
    {
        Notificacion::where('referencia_id', $activacion->id)
            ->delete();
    }
}
