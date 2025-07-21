<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NotificacionService;

class NotificacionController extends Controller
{
    protected $notificacionService;

    public function __construct(NotificacionService $notificacionService)
    {
        $this->notificacionService = $notificacionService;
    }

    public function index(Request $request)
    {
         $usuarioId = $request->user()->id; // Usuario autenticado
        $aplicacionId = $request->query('aplicacion_id'); // Opcional

        $notificaciones = $this->notificacionService->obtenerNotificaciones($usuarioId, $aplicacionId);

        return response()->json($notificaciones);
    }
}