<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class NoticiaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "id" => $this->id,
            "fecha" => Carbon::createFromFormat('Y-m-d', $this->createdAtDate)->format('d/m/Y'),
            "contenido" => $this->contenido,
            "vistas" => $this->vistas,
            "notificar" => $this->notificar
        ];
    }
}