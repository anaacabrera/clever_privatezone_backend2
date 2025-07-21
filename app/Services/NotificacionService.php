<?php

namespace App\Services;

use App\Repositories\NotificacionRepository;

class NotificacionService
{
    protected $notificacionRepository;

    public function __construct(NotificacionRepository $notificacionRepository)
    {
        $this->notificacionRepository = $notificacionRepository;
    }

    public function obtenerNotificaciones($usuarioId, $aplicacionId = null)
    {
        return $this->notificacionRepository->getByUsuarioYAplicacion($usuarioId, $aplicacionId);
    }
}