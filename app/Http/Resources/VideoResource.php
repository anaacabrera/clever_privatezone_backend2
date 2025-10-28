<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class VideoResource extends JsonResource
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
            "archivo" => $this->archivo,
            "titulo" => $this->titulo,
            "codigo" => $this->codigo,
            "aplicaciones" => $this->aplicaciones->pluck('id'),
            "visto" => $userId ? $this->espectadores->contains($userId) : false,
             "url" => $this->archivo
                ? asset('Biblioteca/videos/' . $this->archivo)
                : null,
            "categoria" => $this->categoria ? [
                "id" => $this->categoria->id,
                "nombre" => $this->categoria->nombre,
                "padre_id" => $this->categoria->padre_id,
                "codigo" => $this->categoria->codigo,
                "padre" => $this->categoria->padre ? [
                    "id" => $this->categoria->padre->id,
                    "nombre" => $this->categoria->padre->nombre,
                ] : null,
            ] : null
        ];
    }
}