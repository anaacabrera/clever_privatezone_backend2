<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NuevoSeguimientoEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $seguimiento;
    public $usuario;
    public $soporte;

    /**
     * Crear una nueva instancia del Mailable.
     *
     * @param $soporte
     * @param $usuario
     */
    public function __construct($seguimiento, $usuario, $soporte)
    {
        $this->seguimiento = $seguimiento;
        $this->usuario = $usuario;
        $this->soporte = $soporte;
    }

    /**
     * Construir el mensaje.
     *
     * @return $this
     */
    public function build()
    {
        if ($this->usuario && $this->usuario->rol && $this->usuario->rol->nombre === 'Admin') {
            return $this->subject('Nueva respuesta')
                ->view('emails.nuevo_seguimiento');
        }

        return $this->subject('Nuevo seguimiento')
            ->view('emails.nuevo_seguimiento_admin');
    }
}
