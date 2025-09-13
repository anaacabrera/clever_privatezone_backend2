<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class SeguimientoResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'comentario' => $this->comentario,
            'archivo' => $this->archivo,
            'usuario_id' => $this->usuario_id,
            'is_admin' => $this->usuario && method_exists($this->usuario, 'isAdmin') ? $this->usuario->isAdmin() : false,
            "fecha" => Carbon::createFromFormat('Y-m-d', $this->createdAtDate)->format('d/m/Y'),
            "hora" => Carbon::createFromFormat('H:i:s', $this->createdAtTime)->format('H:i'),
            "url" => $this->archivo
                ? asset('Biblioteca/adjuntos/' . $this->archivo)
                : null,
        ];
    }
}