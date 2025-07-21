<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NuevoSoporteEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $soporte;
    public $usuario;

    /**
     * Crear una nueva instancia del Mailable.
     *
     * @param $soporte
     * @param $usuario
     */
    public function __construct($soporte, $usuario, $view, $subject)
    {
        $this->soporte = $soporte;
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