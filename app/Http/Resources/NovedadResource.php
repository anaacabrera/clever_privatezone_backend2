<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class NovedadResource extends JsonResource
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
            "descripcion" => $this->descripcion,
            "titulo" => $this->titulo,
            "destacada" => $this->destacada,
            "notificar" => $this->notificar,
            "aplicacion_id" => $this->aplicacion ? $this->aplicacion->id : null,
            "aplicacion" => $this->aplicacion ? $this->aplicacion->nombre : null,
            "fecha_novedad" => $this->fecha_novedad ? Carbon::createFromFormat('Y-m-d', $this->fecha_novedad)->format('d/m/Y') : null,
        ];
    }
}
