<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioVideoVistoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'usuario_id' => $this->usuario_id,
            'video_id' => $this->video_id,
            'watched_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'usuario' => $this->usuario ? [
                'id' => $this->usuario->id,
                'username' => $this->usuario->userName,
            ] : null,
            'video' => $this->video ? [
                'id' => $this->video->id,
                'titulo' => $this->video->archivo,
            ] : null,
        ];
    }
}
