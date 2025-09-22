<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class SoporteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        // // Obtener el último seguimiento (puedes usar with('seguimientos') en el controlador)
        // $ultimoSeguimiento = $this->seguimientos->sortByDesc('id')->first();

        // // Lógica para el color
        // if (!$ultimoSeguimiento) {
        //     $color = 'negative';
        // } elseif ($ultimoSeguimiento->usuario_id == $this->usuario_id) {
        //     $color = 'warning';
        // } elseif (
        //     $ultimoSeguimiento->usuario &&
        //     $ultimoSeguimiento->usuario->rol &&
        //     $ultimoSeguimiento->usuario->rol->nombre === 'Admin'
        // ) {
        //     // Ajusta esto según cómo determines si un usuario es admin
        //     $color = 'positive';
        // } else {
        //     $color = '#fff';
        // }

        return [
            "id" => $this->id,
            "fecha" => Carbon::createFromFormat('Y-m-d', $this->createdAtDate)->format('d/m/Y') . ' ' . Carbon::createFromFormat('H:i:s', $this->createdAtTime)->format('H:i'),
            "asunto" => $this->asunto,
            "descripcion" => $this->descripcion,
            "email" => $this->email,
            "usuario" => [
                'id' => $this->usuario->id,
                'nombre' => trim(($this->usuario->nombre ?? '') . ' ' . ($this->usuario->apellido ?? '')),
                'email' => $this->usuario->email,
            ],
            "url" => $this->archivo
                ? asset('Biblioteca/adjuntos/' . $this->archivo)
                : null,
            'archivo' => $this->archivo,
            "estado" => $this->estado,
            "valoracion" => $this->valoracion_id,
            "aplicacion" => $this->aplicacion->nombre ?? null,
            "seguimientos" => SeguimientoResource::collection($this->whenLoaded('seguimientos')),
            "new_message" => $this->pendingRespuesta,
        ];
    }
}
