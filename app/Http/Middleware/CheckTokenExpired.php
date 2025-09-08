<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTokenExpired
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, \Closure $next)
    {
        $token = $request->user()?->currentAccessToken();
        // Expiración por tiempo fijo
        if ($token && $token->expires_at && $token->expires_at->isPast()) {
            $token->delete();
            return response()->json(['message' => 'Token expirado. Por favor, inicia sesión de nuevo.'], 419);
        }
        // Expiración por inactividad (ejemplo: 30 minutos)
        if ($token && $token->last_used_at) {
            $idleLimit = now()->subHours(2); // Cambia el valor según tu necesidad
            if ($token->last_used_at < $idleLimit) {
                $token->delete();
                return response()->json(['message' => 'Sesión expirada por inactividad. Por favor, inicia sesión de nuevo.'], 419);
            }
            // Actualiza el campo last_used_at en cada petición
            $token->forceFill(['last_used_at' => now()])->save();
        }
        return $next($request);
    }
}
