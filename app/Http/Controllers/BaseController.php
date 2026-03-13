<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use App\Services\UserService;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Helpers\FileHelper;
use Faker\Core\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;

class BaseController extends Controller
{
    protected $userService;

    // Centraliza los paths de archivos
    protected static $basePaths = [
        'video' => 'Biblioteca/videos',
        'soporte' => 'Biblioteca/adjuntos',
        'documento' => 'Biblioteca/documentos',
        'seguimiento' => 'Biblioteca/adjuntos',
        'factura' => 'Biblioteca/facturas',
    ];

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    private function handleResponse($data, $model, $request, $message = null)
    {
        $resourceClass = 'App\Http\Resources\\' . Str::studly($model) . 'Resource';

        // Si es un modelo individual y tiene relaciones, recárgalo con relaciones
        if (
            !($data instanceof \Illuminate\Database\Eloquent\Collection) &&
            method_exists($data, 'getKey') &&
            method_exists($data, 'getTable') &&
            method_exists($data, 'withRelations')
        ) {
            $modelClass = get_class($data);
            $data = $modelClass::with($modelClass::withRelations())->find($data->getKey());
        }

        $responseData = class_exists($resourceClass)
            ? ($data instanceof \Illuminate\Database\Eloquent\Collection
                ? $resourceClass::collection($data)->toArray($request)
                : (new $resourceClass($data))->toArray($request))
            : $data;

        if ($message) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $responseData
            ]);
        }

        return response()->json($responseData);
    }

    private function getModelClass($model)
    {
        $modelClass = 'App\Models\\' . Str::studly($model);
        if (!class_exists($modelClass)) {
            throw new ModelNotFoundException("Model '$model' not found");
        }
        return $modelClass;
    }

    private function syncRelations($entity, $modelClass, $request)
    {
        if (method_exists($modelClass, 'withRelations')) {
            foreach ($modelClass::withRelations() as $relation) {
                $relationName = explode(':', $relation)[0];
                if ($request->has($relationName)) {
                    $relationInput = $request->input($relationName);
                    if (is_string($relationInput)) {
                        $relationInput = json_decode($relationInput, true);
                    }
                    if (is_array($relationInput) && !empty($relationInput)) {
                        // Si el primer elemento es un array y tiene 'id', pluck 'id'
                        if (is_array($relationInput[0] ?? null) && isset($relationInput[0]['id'])) {
                            $relationIds = collect($relationInput)
                                ->pluck('id')
                                ->filter(fn($id) => !empty($id))
                                ->toArray();
                        } else {
                            // Si es un array de IDs directamente
                            $relationIds = array_filter($relationInput, fn($id) => !empty($id));
                        }
                        if (method_exists($entity, $relationName)) {
                            $relation = $entity->$relationName();
                            if ($relation instanceof BelongsToMany) {
                                $relation->sync($relationIds);
                            }
                        }
                    }
                }
            }
        }
    }

    private function handleFileUpload($request, $model, $data, $entity, $oldFileName)
    {
        if ($request->hasFile('file')) {
            $basePaths = static::$basePaths;
            $basePath = public_path($basePaths[strtolower($model)]);
            if (!empty($entity->archivo)) {
                $oldFile = $basePath . DIRECTORY_SEPARATOR . $oldFileName;
                if (file_exists($oldFile)) {
                    @unlink($oldFile);
                }
            }
            $fileName = FileHelper::saveFile($basePath, 'file', $model, $data, $entity);
            if ($fileName) {
                $entity->archivo = $fileName;
                $entity->save();
            }
            Log::info('Archivo guardado');
        }

        if ($request->has('ftp')) {
            $basePaths = static::$basePaths;
            $basePath = public_path($basePaths[strtolower($model)]);
            if (!empty($entity->archivo)) {
                $oldFile = $basePath . DIRECTORY_SEPARATOR . $oldFileName;
                if (file_exists($oldFile)) {
                    @unlink($oldFile);
                }
            }
            $originalName = $request->input('archivo');
            $filePath = $basePath . DIRECTORY_SEPARATOR . $originalName;
            $newFileName = FileHelper::renameFile($model, $entity, $originalName);
            $newFilePath = $basePath . DIRECTORY_SEPARATOR . $newFileName;

            if (file_exists($filePath)) {
                rename($filePath, $newFilePath);
                $size = filesize($newFilePath);
                $entity->archivo = $newFileName;
                if (Schema::hasColumn($entity->getTable(), 'size')) {
                    $entity->size = $size;
                }
                $entity->save();
            } else {
                Log::warning("Archivo no encontrado en FTP: $filePath");
            }
        }

        // Actualizar size de un archivo ya existente reemplazado por FTP (edit)
        if ($request->has('ftp_update')) {
            $basePath = public_path(static::$basePaths[strtolower($model)]);
            $filePath = $basePath . DIRECTORY_SEPARATOR . $entity->archivo;

            if (file_exists($filePath)) {
                if (Schema::hasColumn($entity->getTable(), 'size')) {
                    $entity->size = filesize($filePath);
                }
                $entity->save();
                Log::info('Size actualizado por FTP update: ' . $entity->archivo);
            } else {
                Log::warning("Archivo no encontrado para ftp_update: $filePath");
            }
        }
    }

    public function index(Request $request, $model)
    {
        $modelClass = $this->getModelClass($model);
        $query = $modelClass::query();

        if (method_exists($modelClass, 'withRelations')) {
            $query->with($modelClass::withRelations());
        }

        $filters = $request->all();

        foreach ($filters as $key => $value) {
            if ($key == 'usuario_id') {
                $value = $value ?: auth()->id();
            }
            // Filtro por grupo para documentos
            if ($key == 'grupos_id') {
                $instance = new $modelClass;
                if (method_exists($instance, 'grupos')) {
                    $query->whereHas('grupos', function ($q) use ($value) {
                        // Si $value es un array, usamos whereIn
                        if (is_array($value)) {
                            $q->whereIn('grupos.id', $value);
                        } else {
                            $q->where('grupos.id', $value);
                        }
                    });
                }
            }
            // Filtro por aplicación para documentos (a través de grupos)
            elseif ($key == 'aplicacion_id') {
                $instance = new $modelClass;
                if (method_exists($instance, 'grupos')) {
                    $query->whereHas('grupos', function ($q) use ($value) {
                        $q->where('grupos.aplicacion_id', $value);
                    });
                } elseif (method_exists($instance, 'aplicaciones')) {
                    $query->whereHas('aplicaciones', function ($q) use ($value) {
                        $q->where('aplicacion_id', $value);
                    });
                } elseif (Schema::hasColumn($instance->getTable(), 'aplicacion_id')) {
                    $query->where('aplicacion_id', $value);
                }
            }
            // Filtros normales por columna
            elseif (Schema::hasColumn((new $modelClass)->getTable(), $key)) {
                $query->where($key, $value);
            }
        }

        if ($model === 'documento' && Schema::hasColumn($query->getModel()->getTable(), 'fecha_documento')) {
            $data = $query->orderByDesc('fecha_documento')->get();
        } elseif (Schema::hasColumn($query->getModel()->getTable(), 'createdAtDate')) {
            $data = $query->orderByDesc('createdAtDate')->get();
        } else {
            $data = $query->orderByDesc('id')->get();
        }

        return $this->handleResponse($data, $model, $request);
    }

    public function show(Request $request, $model, $id)
    {
        $modelClass = $this->getModelClass($model);
        $data = $modelClass::findOrFail($id);
        return $this->handleResponse($data, $model, $request);
    }

    public function store(Request $request, $model)
    {
        try {
            Log::info('Datos recibidos en el servidor:', $request->all());

            $modelClass = $this->getModelClass($model);
            $data = method_exists($modelClass, 'mapFields') ? $modelClass::mapFields($request->all()) : $request->all();

            if (Schema::hasColumn((new $modelClass)->getTable(), 'usuario_id')) {
                $userId = Auth::id();
                $data['usuario_id'] = $userId;
                Log::info('UserID:', ['user_id' => $userId]);
            }

            Log::info('Data antes de la creación:', $data);

            DB::beginTransaction();
            $entity = $modelClass::create($data);

            $data['id'] = $entity->id;

            $this->syncRelations($entity, $modelClass, $request);
            $this->handleFileUpload($request, $model, $data, $entity, null);

            DB::commit();
            return $this->handleResponse($entity, $model, $request, 'backendMessages.success_create');
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'backendMessages.error_create',
                'error' => 'Error al crear el registro: ' . $e->getMessage()
            ], 400);
        }
    }

    public function update(Request $request, $model, $id)
    {
        try {
            $modelClass = $this->getModelClass($model);
            $entity = $modelClass::findOrFail($id);
            $oldFileName = $entity->archivo;
            Log::info('Data recibidos update:', $request->all());
            DB::beginTransaction();
            $entity->update($request->all());
            Log::info('Datos actualizados:', $entity->toArray());

            $this->syncRelations($entity, $modelClass, $request);
            $this->handleFileUpload($request, $model, $entity->toArray(), $entity, $oldFileName);
            DB::commit();
            return $this->handleResponse($entity, $model, $request, 'backendMessages.success_update');
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'backendMessages.error_update',
                'error' => 'Error al actualizar el registro: ' . $e->getMessage()
            ], 400);
        }
    }

    public function destroy($model, $id)
    {
        $modelClass = $this->getModelClass($model);
        $entity = $modelClass::findOrFail($id);
        $entity->delete();

        return response()->json(['message' => 'Record deleted successfully']);
    }

    public function download($model, $id)
    {
        $modelClass = $this->getModelClass($model);
        $entity = $modelClass::findOrFail($id);

        // Obtén el nombre del archivo (ajusta el campo si es necesario)
        $fileName = $entity->archivo ?? null;
        if (!$fileName) {
            return response()->json(['error' => 'Archivo no encontrado en el registro.'], 404);
        }

        // Obtén la ruta base según el modelo
        $basePaths = static::$basePaths;
        $basePath = public_path($basePaths[strtolower($model)]);
        $filePath = $basePath . DIRECTORY_SEPARATOR . $fileName;

        if (!file_exists($filePath)) {
            return response()->json(['error' => 'Archivo no encontrado en el servidor.'], 404);
        }

        return Response::download($filePath, $fileName, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function getDirectory(Request $request)
    {
        $model = $request->query('model');

        if ($model) {
            switch (strtolower($model)) {
                case 'video':
                    $webPath = '/www/clever_privatezone_backend/public/' . static::$basePaths['video'];
                    return response($webPath);
                case 'documento':
                    $webPath = '/www/clever_privatezone_backend/public/' . static::$basePaths['documento'];
                    return response($webPath);
                default:
                    return response()->json(['error' => 'Modelo no válido'], 400);
            }
        }
    }
}
