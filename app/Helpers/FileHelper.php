<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Request;

class FileHelper
{
    /**
     * Guarda un archivo en una estructura de carpetas año/mes/día.
     *
     * @param string $basePath
     * @param string $inputName
     * @param string|\DateTimeInterface|null $fecha
     * @return string|null
     */

    public static function saveFile($basePath, $inputName = 'file', $model = null, $data, $entity)
    {
        if (!is_dir($basePath)) {
            mkdir($basePath, 0775, true);
        }

        if (\Illuminate\Support\Facades\Request::hasFile($inputName)) {
            $file = \Illuminate\Support\Facades\Request::file($inputName);
            $originalName = $file->getClientOriginalName();

            $fileName = self::renameFile($model, $entity, $originalName);

            $file->move($basePath, $fileName);
            return $fileName;
        }

        return null;
    }

    public static function renameFile($model, $entity, $originalName)
    {
        $fileName = $originalName;
        if ($model === 'video' && !empty($entity->aplicaciones)) {
            $aplicaciones = is_string($entity->aplicaciones)
                ? json_decode($entity->aplicaciones, true)
                : $entity->aplicaciones;
            if (isset($aplicaciones[0])) {
                $app = is_array($aplicaciones[0]) && isset($aplicaciones[0]['id']) ? $aplicaciones[0]['id'] : $aplicaciones[0];
                $nombreApp = $app ? strtolower($app->nombre) : 'app';
                $fileName = 'vid_' . $entity->id . '_' . $nombreApp . '_' . $originalName;
            }
        } elseif ($model === 'soporte' && !empty($entity->id)) {
            $fileName = 'sp_' . $entity->id . '_' . $originalName;
        } elseif ($model === 'seguimiento' && !empty($entity->id) && !empty($entity->soporte_id)) {
            $fileName = 'seg_' . $entity->id . '_' . $entity->soporte_id . '_' . $originalName;
        } elseif ($model === 'documento' && !empty($entity->id)) {
            $fileName = 'doc_' . $entity->id . '_' . $originalName;
        } else {
            $fileName = $originalName;
        }
        return $fileName;
    }
}
