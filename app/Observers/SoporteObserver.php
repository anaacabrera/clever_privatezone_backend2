<?php

namespace App\Observers;

use App\Models\Soporte;
use App\Models\Usuario;
use App\Models\Email;
use App\Models\Notificacion;
use App\Mail\NuevoSoporteEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;

class SoporteObserver
{
    public function created(Soporte $soporte)
    {
        $usuarioSoporte = $soporte->usuario;
        $rol = $usuarioSoporte ? $usuarioSoporte->rol : null;

        $this->checkAndCreateEmail($usuarioSoporte, $soporte);

        if (
            $usuarioSoporte &&
            $rol &&
            $rol->nombre === 'User'
        ) {
            // Notificaciones y emails a admins
            $admins = Usuario::whereHas('rol', function ($q) {
                $q->where('nombre', 'Admin');
            })->get();

            foreach ($admins as $admin) {
                Notificacion::create([
                    'usuario_id'    => $admin->id,
                    'tipo'          => 'soporte',
                    'referencia_id' => $soporte->id,
                    'mensaje'       => 'Se ha añadido un nuevo soporte nº' . $soporte->id,
                    'url'           => '/soporte/' . $soporte->id,
                    'leida'         => false,
                    'aplicacion_id' => $soporte->aplicacion_id
                ]);
            }

            // Enviar email
            $usuario = \App\Models\Usuario::with('rol')->find($soporte->usuario_id);

            Mail::to(env('SOPORTE_EMAIL'))->send(new NuevoSoporteEmail($soporte, $usuario, 'emails.nuevo_soporte_admin', 'Nuevo soporte'));
        }
    }

    public function updated(Soporte $soporte)
    {
        $usuarioSoporte = $soporte->usuario;
        if ($soporte->isDirty('email')) {
            $this->checkAndCreateEmail($usuarioSoporte, $soporte);
        }
    }

    public function deleting(Soporte $soporte)
    {
        $seguimientosIds = $soporte->seguimientos()->pluck('id');
        
        if ($seguimientosIds->isNotEmpty()) {
            // Borrar notificaciones de seguimientos
            Notificacion::whereIn('referencia_id', $seguimientosIds)
                ->where('tipo', 'seguimiento')
                ->delete();
                
            // Borrar archivos adjuntos de seguimientos
            $seguimientos = $soporte->seguimientos()->whereNotNull('archivo')->get();
            foreach ($seguimientos as $seguimiento) {
                $ruta = public_path('Biblioteca/adjuntos/' . $seguimiento->archivo);
                if (File::exists($ruta)) {
                    File::delete($ruta);
                }
            }
        }
        
        Notificacion::where('referencia_id', $soporte->id)
            ->delete();
        if ($soporte->archivo) {
            $ruta = public_path('Biblioteca/adjuntos/' . $soporte->archivo);
            if (File::exists($ruta)) {
                File::delete($ruta);
            }
        }
    }

    private function checkAndCreateEmail(Usuario $usuario, Soporte $soporte)
    {
        if ($usuario && $soporte->email !== $usuario->email) {
            $email = Email::where('email', $soporte->email)->first();
            if (!$email) {
                Email::create([
                    'email' => $soporte->email,
                    'usuario_id' => $usuario->id
                ]);
            }
        }
    }
}
