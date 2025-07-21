<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NuevaSugerenciaEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $sugerencia;
    public $usuario;

    /**
     * Crear una nueva instancia del Mailable.
     *
     * @param $soporte
     * @param $usuario
     */
    public function __construct($sugerencia, $usuario)
    {
        $this->sugerencia = $sugerencia;
        $this->usuario = $usuario;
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
                ->view('emails.nueva_sugerencia');
        }

        return $this->subject('Nueva sugerencia')
            ->view('emails.nueva_sugerencia_admin');
    }
}