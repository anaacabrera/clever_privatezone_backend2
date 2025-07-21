<?php

namespace App\Repositories;

use App\Models\Video;

class VideoRepository
{
    public function all()
    {
        return Video::with(['categoria', 'aplicaciones'])->get();
    }

    public function find($id)
    {
        return Video::with(['categoria', 'aplicaciones'])->findOrFail($id);
    }

    public function create($data)
    {
        $video = Video::create([
            'titulo' => $data['titulo'],
            'nombre' => $data['nombre'],
            'categoria_id' => $data['categoria_id'],
            'createdAtDate' => now()->toDateString(),
            'createdAtTime' => now()->toDateTimeString(),
            'codigo' => $data['codigo']
        ]);

        if (!empty($data['aplicaciones'])) {
            $video->aplicaciones()->sync($data['aplicaciones']);
        }

        return $video;
    }

    public function update($id, $data)
    {
        $video = Video::findOrFail($id);
        $video->update($data);

        if (isset($data['aplicaciones'])) {
            $ids = collect($data['aplicaciones'])->pluck('id')->toArray();
            $video->aplicaciones()->sync($ids);
        }

        return $video;
    }

    public function delete($id)
    {
        $video = Video::findOrFail($id);
        $video->aplicaciones()->detach();
        return $video->delete();
    }
}
