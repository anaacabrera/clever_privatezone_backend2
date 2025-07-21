<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NuevaNoticiaEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $noticia;
    public $usuario;

    /**
     * Crear una nueva instancia del Mailable.
     *
     * @param $soporte
     * @param $usuario
     */
    public function __construct($noticia, $usuario)
    {
        $this->noticia = $noticia;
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
            return $this->subject('Nueva noticia')
                ->view('emails.nueva_noticia');
        }
    }
}