<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class DocumentoResource extends JsonResource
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
            'fecha_documento' => $this->fecha_documento
                ? Carbon::createFromFormat('Y-m-d', $this->fecha_documento)->format('d/m/Y')
                : null,
            "fecha" => Carbon::createFromFormat('Y-m-d', $this->createdAtDate)->format('d/m/Y'),
            "descripcion" => $this->descripcion,
            "titulo" => $this->titulo,
            "archivo" => $this->archivo,
            "size" => $this->size,
            "url" => $this->archivo
                ? asset('Biblioteca/documentos/' . $this->archivo)
                : null,
            "grupos" => $this->grupos->map(function ($grupo) {
                return [
                    "id" => $grupo->id,
                    "nombre" => $grupo->nombre,
                    "aplicacion" => $grupo->aplicacion ? [
                        "id" => $grupo->aplicacion->id,
                        "nombre" => $grupo->aplicacion->nombre,
                    ] : null,
                ];
            }),
            "aplicaciones" => $this->grupos->map(function ($grupo) {
                return $grupo->aplicacion ? $grupo->aplicacion->nombre : null;
            }),
        ];
    }
}
