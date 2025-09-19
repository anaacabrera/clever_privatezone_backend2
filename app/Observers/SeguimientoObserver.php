<?php
namespace App\Observers;

use App\Models\Seguimiento;
use App\Models\Soporte;
use App\Models\Usuario;
use App\Models\Notificacion;
use App\Mail\NuevoSeguimientoEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class SeguimientoObserver
{
    public function created(Seguimiento $seguimiento)
    {
        // Cargar relaciones necesarias
        $usuario = Usuario::with('rol')->find($seguimiento->usuario_id);
        $soporte = Soporte::find($seguimiento->soporte_id);

        // Actualizar pendingRespuesta
        if ($soporte) {
            if ($usuario && $usuario->rol && $usuario->rol->nombre === 'Admin') {
                $soporte->pendingRespuesta = 1;
            } else {
                $soporte->pendingRespuesta = 0;
            }
            $soporte->save();
        }

        //Envío de emails
        if ($usuario && $usuario->rol && $usuario->rol->nombre === 'Admin') {
            try {
                if (filter_var($usuario->email, FILTER_VALIDATE_EMAIL)) {
                    Mail::to($soporte->email)->send(new NuevoSeguimientoEmail($seguimiento, $usuario, $soporte));
                } else {
                    Log::warning("Email no válido omitido: {$soporte->email}");
                }
            } catch (\Exception $e) {
                // Registrar error pero continuar con el proceso
                Log::error("Error al enviar email a {$soporte->email}: {$e->getMessage()}");
            }
        } else {
            Mail::to(env('SOPORTE_EMAIL'))->send(new NuevoSeguimientoEmail($seguimiento, $usuario, $soporte));
        }

        // ----------- NOTIFICACIONES -----------
        if ($usuario && $usuario->rol && $soporte) {
            if (
                $usuario->rol->nombre === 'Admin' &&
                $soporte->usuario_id != $seguimiento->usuario_id 
            ) {
                // Notificar al usuario dueño del soporte
                Notificacion::create([
                    'usuario_id'    => $soporte->usuario_id,
                    'tipo'          => 'seguimiento',
                    'referencia_id' => $seguimiento->id,
                    'titulo'        => 'Nuevo seguimiento',
                    'mensaje'       => 'Tu soporte nº' . $seguimiento->soporte_id . ' ha recibido una respuesta del equipo técnico.',
                    'url'           => '/soporte/' . $seguimiento->soporte_id,
                    'leida'         => false,
                    'aplicacion_id' => $soporte->aplicacion_id
                ]);
            } elseif ($usuario->rol->nombre === 'User') {
                // Notificar a todos los admins
                $admins = Usuario::whereHas('rol', function ($q) {
                    $q->where('nombre', 'Admin');
                })->get();

                foreach ($admins as $admin) {
                    Notificacion::create([
                        'usuario_id'    => $admin->id,
                        'tipo'          => 'seguimiento',
                        'referencia_id' => $seguimiento->id,
                        'titulo'        => 'Nuevo seguimiento',
                        'mensaje'       => 'Se ha añadido un nuevo seguimiento para el soporte nº' . $seguimiento->soporte_id,
                        'url'           => '/soporte/' . $seguimiento->soporte_id,
                        'leida'         => false,
                        'aplicacion_id' => $soporte ? $soporte->aplicacion_id : null
                    ]);
                }
            }
        }
    }

    public function deleting(Seguimiento $seguimiento)
    {
        Notificacion::where('referencia_id', $seguimiento->id)
            ->delete();
            
        if ($seguimiento->archivo) {
            $ruta = public_path('Biblioteca/adjuntos/' . $seguimiento->archivo);
            if (File::exists($ruta)) {
                File::delete($ruta);
            }
        }
    }
}