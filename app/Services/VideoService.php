<?php

namespace App\Services;

use App\Helpers\FileHelper;

use App\Repositories\VideoRepository;
use Carbon\Carbon;

class VideoService
{
    protected $videoRepository;

    public function __construct(VideoRepository $videoRepository)
    {
        $this->videoRepository = $videoRepository;
    }

    public function getAllVideos()
    {
        return $this->videoRepository->all();
    }

    public function getVideoById($id)
    {
        return $this->videoRepository->find($id);
    }


    public function createVideo($data)
    {
        // Procesar aplicaciones para asegurar que sea un array de IDs válidos
        $aplicacionIds = [];
        if (isset($data['aplicaciones'])) {
            if (is_string($data['aplicaciones'])) {
                $aplicaciones = json_decode($data['aplicaciones'], true) ?? [];
            } else {
                $aplicaciones = $data['aplicaciones'];
            }

            // Si es array de objetos con 'id'
            if (
                is_array($aplicaciones) &&
                isset($aplicaciones[0]) &&
                is_array($aplicaciones[0]) &&
                array_key_exists('id', $aplicaciones[0])
            ) {
                $aplicacionIds = collect($aplicaciones)->pluck('id')->all();
            } else {
                $aplicacionIds = $aplicaciones;
            }
        }

        // Filtra cualquier valor vacío o no numérico
        $aplicacionIds = collect($aplicacionIds)
            ->filter(fn($id) => !empty($id) && is_numeric($id))
            ->values()
            ->all();

        $data['aplicaciones'] = $aplicacionIds;

        $video = $this->videoRepository->create($data);

        // Crear carpetas año/mes/día
        $basePath = public_path('www/web/files/videos');
        // FileHelper::saveFileWithDateFolders($basePath, 'file', $video->createdAtDate ?? now());

        return $video;
    }

    public function updateVideo($id, $data)
    {
        return $this->videoRepository->update($id, $data);
    }

    public function deleteVideo($id)
    {
        return $this->videoRepository->delete($id);
    }
}
