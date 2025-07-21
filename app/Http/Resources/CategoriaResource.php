<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoriaResource extends JsonResource
{
    public static $wrap = null;

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'codigo' => $this->codigo,
            'padre_id' => $this->padre_id,
            'videos' => VideoResource::collection($this->whenLoaded('videos')),
            'subcategorias' => CategoriaResource::collection($this->subcategorias ?? collect()),
        ];
    }
}
