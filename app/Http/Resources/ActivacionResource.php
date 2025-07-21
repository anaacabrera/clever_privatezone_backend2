<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class ActivacionResource extends JsonResource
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
            "idInstalacion" => $this->idInstalacion,
            "claveActivacion" => $this->activacionKey,
            "comentario" => $this->adminComment,
            "estado" => $this->estado,
            "usuario" => [
                'id' => $this->usuario->id,       // Solo el id
                'nombre' => trim(($this->usuario->nombre ?? '') . ' ' . ($this->usuario->apellido ?? '')),
            ],
            "aplicacion" => $this->aplicacion ? [
                'id' => $this->aplicacion->id,
                'nombre' => $this->aplicacion->nombre,
                'num_puestos' => $this->aplicacion->num_puestos,
            ] : null,
        ];
    }
}
