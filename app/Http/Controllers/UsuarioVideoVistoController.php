<?php

namespace App\Http\Controllers;

use App\Models\UsuarioVideoVisto;

class UsuarioVideoVistoController extends Controller
{
    public function eliminarPorVideo($id)
    {
        try {
            // Verifica si existen registros relacionados
            $registrosEliminados = UsuarioVideoVisto::eliminarPorVideo($id);

            if ($registrosEliminados > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'backendMessages.success_reset_visitas',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'backendMessages.non_visitas_reset',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'backendMessages.error_reset_visitas',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
