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

    public static function saveFile($basePath, $inputName = 'file', $model = null, $data)
    {
        if (!is_dir($basePath)) {
            mkdir($basePath, 0775, true);
        }

        if (\Illuminate\Support\Facades\Request::hasFile($inputName)) {
            $file = \Illuminate\Support\Facades\Request::file($inputName);
            $originalName = $file->getClientOriginalName();

            // Renombrado según tipo
            if ($model === 'video' && !empty($data['aplicaciones'])) {
                if (is_string($data['aplicaciones'])) {
                    $aplicaciones = json_decode($data['aplicaciones'], true);
                }
                if (isset($aplicaciones[0])) {
                    $appId = is_array($aplicaciones) && isset($aplicaciones[0]) ? $aplicaciones[0] : null;
                    $app = \App\Models\Aplicacion::find($appId);
                    $nombreApp = $app ? strtolower($app->nombre) : 'app';
                    $fileName = 'vid_' . $data['id'] . '_'. $nombreApp . '_' . $originalName;
                }
            } elseif ($model === 'soporte' && !empty($data['id'])) {
                $fileName = 'sp' . $data['id'] . '_' . $originalName;
            } elseif ($model === 'seguimiento' && !empty($data['id']) && !empty($data['soporte_id'])) {
                $fileName = 'sg_' . $data['id'] . '_' . $data['soporte_id'] . '_' . $originalName;
            } elseif ($model === 'documento' && !empty($data['id'])) {
                $fileName = 'doc_' . $data['id'] . '_' . $originalName;
            } else {
                $fileName = $originalName;
            }

            $file->move($basePath, $fileName);
            return $fileName;
        }

        return null;
    }
}
