<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class FacturaResource extends JsonResource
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
            'fecha_emision' => $this->fecha_emision
                ? Carbon::createFromFormat('Y-m-d', $this->fecha_emision)->format('d/m/Y')
                : null,
            "num" => $this->num,
            "archivo" => $this->archivo,
            "size" => $this->size,
            "url" => $this->archivo
                ? asset('Biblioteca/facturas/' . $this->archivo)
                : null,
           "usuario_id"=> $this->usuario_id,
            "usuario" => [
                'id' => $this->usuario->id,
                'nombre' => trim(($this->usuario->nombre ?? '') . ' ' . ($this->usuario->apellido ?? '')),
                'userName' => $this->usuario->userName,
            ],
        ];
    }
}
