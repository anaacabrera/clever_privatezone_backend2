<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NuevaActivacionEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $activacion;
    public $usuario;

    /**
     * Crear una nueva instancia del Mailable.
     *
     * @param $soporte
     * @param $usuario
     */
    public function __construct($activacion, $usuario, $view, $subject)
    {
        $this->activacion = $activacion;
        $this->usuario = $usuario;
        $this->view = $view;
        $this->subject = $subject;
    }

    /**
     * Construir el mensaje.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->subject)
            ->view($this->view);
    }
}
