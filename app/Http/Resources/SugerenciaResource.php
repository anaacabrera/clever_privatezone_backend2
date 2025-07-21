<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class SugerenciaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
         $userId = auth()->id();

        return [
            "id" => $this->id,
            "fecha" => Carbon::createFromFormat('Y-m-d', $this->createdAtDate)->format('d/m/Y'),
            "descripcion" => $this->descripcion,
            "comentario" => $this->comentario,
            "isSolved" => $this->isSolved,
            "votos" => $this->votantes->count(),
            "votado" => $userId ? $this->votantes->contains($userId) : false,
            "usuario" => [
                'id' => $this->usuario->id,
                'nombre' => trim(($this->usuario->nombre ?? '') . ' ' . ($this->usuario->apellido ?? ''))
            ],
            "aplicacion" => $this->aplicacion->nombre ?? null
        ];
    }
}
