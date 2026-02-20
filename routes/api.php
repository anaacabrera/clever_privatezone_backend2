<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivacionController;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\SugerenciaController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\UsuarioVideoVistoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Ruta para obtener el usuario autenticado
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rutas públicas
Route::post('login', [UserController::class, 'login']);
Route::middleware('auth:sanctum')->post('logout', [UserController::class, 'logout']);

// Rutas protegidas por autenticación
Route::middleware(['auth:sanctum'])->group(function () {

    // CRUD genérico para cualquier modelo
    Route::prefix('data')->group(function () {
        Route::get('{model}', [BaseController::class, 'index']);      // Listar todos
        Route::get('{model}/{id}', [BaseController::class, 'show']);  // Mostrar uno
        Route::post('{model}', [BaseController::class, 'store']);     // Crear
        Route::match(['put', 'post'], '{model}/{id}', [BaseController::class, 'update']);
        Route::delete('{model}/{id}', [BaseController::class, 'destroy']); // Eliminar
    });

    // Usuario
    Route::post('usuario/create-user', [UserController::class, 'store']);
    Route::put('usuario/update-user/{id}', [UserController::class, 'update']);
    Route::post('usuario/validar-clave-admin', [UserController::class, 'validarClaveAdmin']);
    Route::post('usuario/enviar-clave-admin', [UserController::class, 'enviarClaveAdmin']);

    // Activaciones
    Route::get('activaciones/total', [ActivacionController::class, 'getActivacionesPorUsuario']);
    Route::post('activacion/create-activacion', [ActivacionController::class, 'store']);
    Route::put('activacion/update-activacion/{id}/regenerar', [ActivacionController::class, 'regenerar']);
    // Videos
    Route::post('video/create-video', [VideoController::class, 'store']);
    Route::post('video/update-video/{id}', [VideoController::class, 'update']);
    Route::delete('usuario_video_visto/{id}', [UsuarioVideoVistoController::class, 'eliminarPorVideo']);

    // Categorías
    Route::post('categoria/create-categoria', [CategoriaController::class, 'store']);
    Route::get('categoria/get-categorias', [CategoriaController::class, 'index']); // Listar categorías con hijos
    Route::get('categoria/{id}', [CategoriaController::class, 'show']); // Mostrar una categoría con hijos

    //Seguimientos
    Route::post('seguimiento/create-seguimiento', [\App\Http\Controllers\SeguimientoController::class, 'store']);

    //Soporte
    Route::post('soporte/create-soporte', [\App\Http\Controllers\SoporteController::class, 'store']);
    Route::post('soporte/cerrar-por-fecha', [\App\Http\Controllers\SoporteController::class, 'cerrarAnterioresAFecha']);

    //Facturas
    Route::post('/facturas/upload-folder', [FacturaController::class, 'storeMultiple']);

    //Notificaciones
    Route::get('/notificacion/get-notificaciones', [\App\Http\Controllers\NotificacionController::class, 'index']);

    //Sugerencias
    Route::post('sugerencia/create-sugerencia', [SugerenciaController::class, 'store']);

    Route::put('sugerencia/update-sugerencia/{id}/votar', [SugerenciaController::class, 'votar']);

    // Descargar archivos
    Route::get('/{model}/{id}/download', [BaseController::class, 'download']);

    // Obtener estructura de directorios
    Route::get('/get-directory', [BaseController::class, 'getDirectory']);

    Route::post('assistant/ask', [\App\Http\Controllers\AssistantController::class, 'ask']);

    Route::get('user/check', [UserController::class, 'check']);
});
