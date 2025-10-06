<?php

namespace App\Providers;

use App\Models\Activacion;
use App\Models\Factura;
use App\Models\Novedad;
use App\Models\Documento;
use App\Models\Noticia;
use App\Models\Video;
use Illuminate\Support\ServiceProvider;

use App\Models\Soporte;
use App\Observers\SoporteObserver;
use App\Models\Seguimiento;
use App\Observers\SeguimientoObserver;
use App\Models\Sugerencia;
use App\Observers\SugerenciaObserver;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Soporte::observe(SoporteObserver::class);
        Seguimiento::observe(SeguimientoObserver::class);
        Sugerencia::observe(SugerenciaObserver::class);
        Novedad::observe(\App\Observers\NovedadObserver::class);
        Factura::observe(\App\Observers\FacturaObserver::class);
        Noticia::observe(\App\Observers\NoticiaObserver::class);
        Documento::observe(\App\Observers\DocumentoObserver::class);
        Activacion::observe(\App\Observers\ActivacionObserver::class);
        Video::observe(\App\Observers\VideoObserver::class);

        Sanctum::authenticateAccessTokensUsing(
            static function (PersonalAccessToken $accessToken, bool $is_valid) {
                $minutes = 300; // Sesión expira en 5 horas 
                if (!$accessToken->last_used_at) {
                    return $is_valid && $accessToken->created_at->gt(now()->subMinutes($minutes));
                }

                return $is_valid && $accessToken->last_used_at->gt(now()->subMinutes($minutes));
            }
        );
    }
}
