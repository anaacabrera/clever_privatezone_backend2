<?php

namespace App\Repositories;

use App\Models\Notificacion;

class NotificacionRepository
{
    public function getByUsuarioYAplicacion($usuarioId, $aplicacionId = null)
    {
        $baseQuery = Notificacion::where('usuario_id', $usuarioId);

        if ($aplicacionId !== null) {
            $baseQuery->where('aplicacion_id', $aplicacionId);
        }

        // 1. Traer todas las no leídas
        $noLeidas = (clone $baseQuery)
            ->where('leida', false)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalNoLeidas = $noLeidas->count();

        // 2. Si hay menos de 10, traer leídas hasta completar 10
        if ($totalNoLeidas < 10) {
            $faltan = 10 - $totalNoLeidas;
            $leidas = (clone $baseQuery)
                ->where('leida', true)
                ->orderBy('created_at', 'desc')
                ->limit($faltan)
                ->get();
            // Unir ambas colecciones
            return $noLeidas->concat($leidas);
        }

        // 3. Si hay 10 o más no leídas, solo muestra las no leídas
        return $noLeidas;
    }
}
